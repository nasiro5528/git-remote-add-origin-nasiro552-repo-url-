const express = require('express');
const fetch = require('node-fetch');
const cors = require('cors');
const app = express();
const PORT = process.env.PORT || 3000;

app.use(cors());
app.use(express.json());

app.post('/api/getKebeleInfo', async (req, res) => {
    const query = req.body.query;
    const googleApiUrl = `https://api.example.com/search?q=${encodeURIComponent(query)}`; // Replace with actual API URL

    try {
        const response = await fetch(googleApiUrl, {
            headers: { 'Authorization': 'Bearer YOUR_API_KEY' } // Add your API key if needed
        });
        const data = await response.json();
        const answer = data.items[0].snippet; // Adjust based on API response structure
        res.json({ answer });
    } catch (error) {
        res.status(500).json({ error: 'Failed to fetch data' });
    }
});

app.listen(PORT, () => {
    console.log(`Server is running on port ${PORT}`);
});