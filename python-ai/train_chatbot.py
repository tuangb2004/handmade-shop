import torch
import torch.nn as nn
import torch.optim as optim
from transformers import AutoModel, AutoTokenizer
import numpy as np
import json
import re
from sklearn.model_selection import train_test_split
from torch.utils.data import Dataset, DataLoader
from collections import Counter
import logging
from sklearn.metrics import classification_report
from tqdm import tqdm

# ==============================
# Logging
# ==============================
logging.basicConfig(level=logging.INFO, format='%(asctime)s - %(levelname)s - %(message)s')
logger = logging.getLogger(__name__)

# ==============================
# Preprocess
# ==============================
def preprocess_text(text):
    text = text.lower()
    text = re.sub(r'[^\w\sàáảãạăắằẳẵặâấầẩẫậèéẻẽẹêếềểễệìíỉĩịòóỏõọôốồổỗộơớờởỡợùúủũụưứừửữựỳýỷỹỵ0-9]', '', text)
    text = re.sub(r'\s+', ' ', text).strip()
    return text

# ==============================
# Load intents
# ==============================
logger.info("Loading intents.json...")
with open('intents.json', 'r', encoding='utf-8') as f:
    intents = json.load(f)

all_texts, all_tags = [], []
tag_to_idx = {tag: idx for idx, tag in enumerate(intents['tags'])}

for intent in intents['intents']:
    for pattern in intent['patterns']:
        temp_pattern = (
            pattern.replace('{location}', 'địa điểm')
                   .replace('{price}', 'mức giá')
                   .replace('{property_type}', 'loại hình')
        )
        all_texts.append(preprocess_text(temp_pattern))
        all_tags.append(tag_to_idx[intent['tag']])

tag_counts = Counter(all_tags)
logger.info("Tag distribution:")
for tag_idx, count in tag_counts.items():
    tag_name = [name for name, idx in tag_to_idx.items() if idx == tag_idx][0]
    logger.info(f"{tag_name}: {count} patterns")

# ==============================
# PhoBERT
# ==============================
logger.info("Loading PhoBERT model and tokenizer...")
tokenizer = AutoTokenizer.from_pretrained("vinai/phobert-base")
phobert = AutoModel.from_pretrained("vinai/phobert-base")

# ==============================
# Dataset
# ==============================
class IntentDataset(Dataset):
    def __init__(self, texts, tags, tokenizer, max_len=128):
        self.texts = texts
        self.tags = tags
        self.tokenizer = tokenizer
        self.max_len = max_len
    
    def __len__(self):
        return len(self.texts)
    
    def __getitem__(self, idx):
        text = str(self.texts[idx])
        tag = self.tags[idx]
        encoding = self.tokenizer(
            text, max_length=self.max_len,
            padding='max_length', truncation=True,
            return_tensors='pt'
        )
        return {
            'input_ids': encoding['input_ids'].squeeze(0),
            'attention_mask': encoding['attention_mask'].squeeze(0),
            'tag': torch.tensor(tag, dtype=torch.long)
        }

# ==============================
# Train/Val split
# ==============================
logger.info("Splitting data into train/val...")
try:
    train_texts, val_texts, train_tags, val_tags = train_test_split(
        all_texts, all_tags, test_size=0.2, random_state=42, stratify=all_tags
    )
except ValueError:
    logger.warning("Not enough samples for stratify → falling back to random split")
    train_texts, val_texts, train_tags, val_tags = train_test_split(
        all_texts, all_tags, test_size=0.2, random_state=42, stratify=None
    )

train_dataset = IntentDataset(train_texts, train_tags, tokenizer)
val_dataset = IntentDataset(val_texts, val_tags, tokenizer)
train_loader = DataLoader(train_dataset, batch_size=16, shuffle=True)
val_loader = DataLoader(val_dataset, batch_size=16)

# ==============================
# Model
# ==============================
class BiLSTM_Attention(nn.Module):
    def __init__(self, num_tags, hidden_dim=256):
        super().__init__()
        self.phobert = phobert
        for p in self.phobert.parameters():
            p.requires_grad = False
        self.lstm = nn.LSTM(
            phobert.config.hidden_size, hidden_dim//2,
            num_layers=1, bidirectional=True, batch_first=True
        )
        self.attention = nn.Sequential(
            nn.Linear(hidden_dim, hidden_dim),
            nn.Tanh(),
            nn.Linear(hidden_dim, 1, bias=False)
        )
        self.hidden2tag = nn.Linear(hidden_dim, num_tags)

    def forward(self, input_ids, attention_mask):
        outputs = self.phobert(input_ids=input_ids, attention_mask=attention_mask)
        embeddings = outputs.last_hidden_state
        lstm_out, _ = self.lstm(embeddings)
        att_weights = torch.softmax(self.attention(lstm_out), dim=1)
        context_vector = torch.sum(att_weights * lstm_out, dim=1)
        return self.hidden2tag(context_vector)

# ==============================
# Training setup
# ==============================
device = torch.device("cuda" if torch.cuda.is_available() else "cpu")
model = BiLSTM_Attention(num_tags=len(tag_to_idx)).to(device)
optimizer = optim.AdamW(model.parameters(), lr=5e-4)
scheduler = optim.lr_scheduler.StepLR(optimizer, step_size=2, gamma=0.8)

# Label smoothing loss
class LabelSmoothingLoss(nn.Module):
    def __init__(self, classes, smoothing=0.1):
        super().__init__()
        self.confidence = 1.0 - smoothing
        self.smoothing = smoothing
        self.cls = classes
    def forward(self, pred, target):
        logprobs = torch.nn.functional.log_softmax(pred, dim=-1)
        nll_loss = -logprobs.gather(dim=-1, index=target.unsqueeze(1)).squeeze(1)
        smooth_loss = -logprobs.mean(dim=-1)
        return (self.confidence * nll_loss + self.smoothing * smooth_loss).mean()

criterion = LabelSmoothingLoss(len(tag_to_idx), smoothing=0.1)

# ==============================
# Train loop
# ==============================
epochs = 10
best_acc = 0
model_path = "chatbot_model.pth"

for epoch in range(epochs):
    model.train()
    total_loss = 0

    logger.info(f"Epoch {epoch+1}/{epochs} - Training...")
    for batch in tqdm(train_loader, desc=f"Train {epoch+1}", unit="batch"):
        optimizer.zero_grad()
        input_ids, attention_mask, tags = (
            batch['input_ids'].to(device),
            batch['attention_mask'].to(device),
            batch['tag'].to(device)
        )
        outputs = model(input_ids, attention_mask)
        loss = criterion(outputs, tags)
        loss.backward()
        optimizer.step()
        total_loss += loss.item()
    scheduler.step()

    # Validation
    model.eval()
    correct, total, val_loss = 0, 0, 0
    preds, labels = [], []
    logger.info(f"Epoch {epoch+1}/{epochs} - Validating...")
    for batch in tqdm(val_loader, desc=f"Valid {epoch+1}", unit="batch"):
        input_ids, attention_mask, tags = (
            batch['input_ids'].to(device),
            batch['attention_mask'].to(device),
            batch['tag'].to(device)
        )
        outputs = model(input_ids, attention_mask)
        loss = criterion(outputs, tags)
        val_loss += loss.item()
        _, predicted = torch.max(outputs, 1)
        correct += (predicted == tags).sum().item()
        total += tags.size(0)
        preds.extend(predicted.cpu().numpy())
        labels.extend(tags.cpu().numpy())

    acc = correct / total if total > 0 else 0
    logger.info(f"Epoch {epoch+1}/{epochs} - "
                f"Train Loss: {total_loss/len(train_loader):.4f} - "
                f"Val Loss: {val_loss/len(val_loader):.4f} - "
                f"Val Acc: {acc:.4f}")

    if acc > best_acc:
        best_acc = acc
        torch.save(model.state_dict(), model_path)
        logger.info(f"Saved best model (Acc: {best_acc:.4f})")

logger.info("Training finished")
logger.info("Classification Report:\n" +
            classification_report(labels, preds, target_names=list(tag_to_idx.keys())))
