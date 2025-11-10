import torch
import os
import torch.nn as nn
from transformers import AutoModel, AutoTokenizer
import numpy as np
import re
import json
import logging
from flask import Flask, request, jsonify
from flask_cors import CORS

# Configure logging
logging.basicConfig(level=logging.DEBUG, format='%(asctime)s - %(levelname)s - %(message)s')
logger = logging.getLogger(__name__)

# Initialize Flask app
app = Flask(__name__)
CORS(app)  # Enable CORS for all routes

try:
    # Load PhoBERT
    logger.info("Loading PhoBERT model and tokenizer...")
    phobert = AutoModel.from_pretrained("vinai/phobert-base")
    tokenizer = AutoTokenizer.from_pretrained("vinai/phobert-base")
except Exception as e:
    logger.error(f"Failed to load PhoBERT: {str(e)}")
    raise

# Define model (same as in train_chatbot.py)
class BiLSTM_Att_CRF(nn.Module):
    def __init__(self, num_tags, hidden_dim=256):
        super(BiLSTM_Att_CRF, self).__init__()
        self.num_tags = num_tags
        self.hidden_dim = hidden_dim
        
        self.phobert = phobert
        for param in self.phobert.parameters():
            param.requires_grad = False
        
        self.lstm = nn.LSTM(phobert.config.hidden_size, hidden_dim // 2, 
                           num_layers=1, bidirectional=True, batch_first=True)
        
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
        
        att_weights = self.attention(lstm_out)
        att_weights = torch.softmax(att_weights, dim=1)
        context_vector = torch.sum(att_weights * lstm_out, dim=1)
        
        emissions = self.hidden2tag(context_vector)
        return emissions

# Load intents
try:
    logger.info("Loading intents.json...")
    with open('intents.json', 'r', encoding='utf-8') as f:
        intents = json.load(f)
    tag_to_idx = {tag: idx for idx, tag in enumerate(intents['tags'])}
    idx_to_tag = {idx: tag for tag, idx in tag_to_idx.items()}
except Exception as e:
    logger.error(f"Failed to load intents.json: {str(e)}")
    raise

# Initialize model
device = torch.device("cuda" if torch.cuda.is_available() else "cpu")
logger.info(f"Using device: {device}")

try:
    model = BiLSTM_Att_CRF(num_tags=len(tag_to_idx)).to(device)
except Exception as e:
    logger.error(f"Failed to initialize model: {str(e)}")
    raise

# Load model weights
model_path = 'chatbot_model.pth'
try:
    if os.path.exists(model_path):
        model.load_state_dict(torch.load(model_path, map_location=device))
        model.eval()
        logger.info(f"Successfully loaded model from {model_path}")
    else:
        logger.error(f"Model file {model_path} not found")
        raise FileNotFoundError(f"Model file {model_path} not found")
except Exception as e:
    logger.error(f"Failed to load model weights: {str(e)}")
    raise

# Text preprocessing
def preprocess_text(text):
    try:
        text = text.lower()
        text = re.sub(r'[^\w\sàáảãạăắằẳẵặâấầẩẫậèéẻẽẹêếềểễệìíỉĩịòóỏõọôốồổỗộơớờởỡợùúủũụưứừửữựỳýỷỹỵ0-9]', '', text)
        text = re.sub(r'\s+', ' ', text).strip()
        return text
    except Exception as e:
        logger.error(f"Error in preprocess_text: {str(e)}")
        raise

# Intent prediction
def predict_intent(text):
    try:
        logger.debug(f"Predicting intent for text: {text}")
        processed_text = preprocess_text(text)
        # Replace placeholders to match training data
        temp_text = processed_text.replace('sản phẩm', '{product}').replace('mức giá', '{price}').replace('chất liệu', '{material}')
        
        inputs = tokenizer(
            temp_text,
            return_tensors="pt", 
            padding=True, 
            truncation=True,
            max_length=128
        )
        
        inputs = {k: v.to(device) for k, v in inputs.items()}
        
        with torch.no_grad():
            outputs = model(inputs['input_ids'], inputs['attention_mask'])
            predicted_idx = torch.argmax(outputs, dim=1).item()
        
        predicted_intent = idx_to_tag[predicted_idx]
        logger.debug(f"Predicted intent: {predicted_intent}")
        return predicted_intent
    except Exception as e:
        logger.error(f"Error in predict_intent: {str(e)}")
        raise

# Entity Extraction (Adapted for handmade products)
def extract_entities(user_input, intent):
    entities = {}
    lower_input = user_input.lower()

    # Patterns for handmade product context
    product_keywords = ["trang sức", "vòng tay", "nhẫn", "bông tai", "túi xách", "quần áo", "nến", "đồ gốm", "thêu", "đan lát", "đồ da", "hàng thủ công"]
    material_keywords = ["gỗ", "vải", "da", "kim loại", "bạc", "vàng", "đá quý", "len", "sứ", "thủy tinh", "tre"]
    price_keywords = [
        r'\d+\s*(tỷ|tỉ)', r'\d+\s*(triệu)', r'\d+\s*(nghìn|ngàn)', r'\d+\s*(triệu|tỷ|tỉ|nghìn|ngàn)\s*đ', 
        r'\d+\s*tr', r'\d+\s*k', r'dưới\s*\d+\s*(triệu|nghìn|ngàn)', 
        r'từ\s*\d+\s*(triệu|nghìn|ngàn)\s*đến\s*\d+\s*(triệu|nghìn|ngàn)'
    ]
    
    # Extract product
    for prod_kw in product_keywords:
        if prod_kw in lower_input:
            entities['product'] = prod_kw.title()
            break
    
    # Extract material
    for mat_kw in material_keywords:
        if mat_kw in lower_input:
            entities['material'] = mat_kw.title()
            break

    # Extract price
    for price_pattern in price_keywords:
        match = re.search(price_pattern, lower_input)
        if match:
            entities['price'] = match.group(0)
            break
            
    logger.debug(f"Extracted entities: {entities}")
    return entities

# Get response with context-aware replacement
def get_response(intent, entities=None, user_input=None):
    try:
        for intent_data in intents['intents']:
            if intent_data['tag'] == intent:
                responses = intent_data['responses']
                response = np.random.choice(responses)
                
                # Replace placeholders with extracted entities
                if entities:
                    if '{product}' in response and 'product' in entities:
                        response = response.replace('{product}', entities['product'])
                    if '{price}' in response and 'price' in entities:
                        response = response.replace('{price}', entities['price'])
                    if '{material}' in response and 'material' in entities:
                        response = response.replace('{material}', entities['material'])
                
                logger.debug(f"Selected response: {response}")
                return response
        logger.warning(f"No specific response found for intent: {intent}. Using fallback.")
        return intents['intents'][-1]['metadata']['fallback_response']
    except Exception as e:
        logger.error(f"Error in get_response: {str(e)}")
        return intents['intents'][-1]['metadata']['fallback_response']

# API endpoint
@app.route('/chat', methods=['POST'])
def chat():
    try:
        logger.info("Received chat request")
        data = request.get_json()
        if not data or 'message' not in data:
            logger.warning("No message provided in request")
            return jsonify({'error': 'No message provided'}), 400
            
        user_input = data['message'].strip()
        if not user_input:
            logger.warning("Empty message received")
            return jsonify({'error': 'Empty message'}), 400
        
        logger.info(f"Processing user input: {user_input}")
        intent = predict_intent(user_input)
        
        # Extract entities after intent prediction
        entities = extract_entities(user_input, intent)
        
        response = get_response(intent, entities, user_input)
        logger.info(f"Returning response: {response}")
        return jsonify({'response': response})
    
    except Exception as e:
        logger.error(f"Error in chat endpoint: {str(e)}")
        return jsonify({'response': intents['intents'][-1]['metadata']['fallback_response']}), 500

if __name__ == '__main__':
    logger.info("Starting Flask server...")
    app.run(host='0.0.0.0', port=5000, debug=True)