import handler from './api/game-data.js';
import dotenv from 'dotenv';

// Load environment variables
dotenv.config();

// Mock Vercel request and response
const mockReq = {
  method: 'GET'
};

const mockRes = {
  statusCode: 200,
  headers: {},
  status(code) {
    this.statusCode = code;
    return this;
  },
  json(data) {
    console.log('📡 API Response:\n');
    console.log('Status:', this.statusCode);
    console.log('Data:', JSON.stringify(data, null, 2));
    
    if (data.status === 'success') {
      console.log('\n✅ API Test Successful!');
      console.log(`📝 Questions: ${data.questions.length}`);
      console.log(`🃏 Cards: ${data.cards.length}`);
    } else {
      console.log('\n❌ API Test Failed!');
      console.log('Error:', data.message);
    }
  }
};

console.log('🧪 Testing API endpoint locally...\n');
handler(mockReq, mockRes);
