<?php
require_once __DIR__ . '/../config/config.php';

class OpenAI {
    private $apiKey;
    private $apiUrl = 'https://api.openai.com/v1/chat/completions';
    
    public function __construct($apiKey = null) {
        if ($apiKey) {
            $this->apiKey = $apiKey;
        } else if (defined('OPENAI_API_KEY')) {
            $this->apiKey = OPENAI_API_KEY;
        } else {
            throw new Exception('OpenAI API key not found. Please set OPENAI_API_KEY in config/config.php');
        }
    }

    // NOTE - Datakult: that is the function that is used to generate the monologue
    // you can tweak it how u like 
    
    public function generateMonologue($headline, $context = '') {
        if (empty($this->apiKey)) {
            throw new Exception('OpenAI API key is not set');
        }
        
        $prompt = $this->buildMonologuePrompt($headline, $context);
        
        $data = [
            'model' => 'gpt-3.5-turbo',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'You are a professional news presenter and content creator. Generate engaging, informative monologues for streamers to read about news headlines. Keep the tone conversational but informative, suitable for live streaming.'
                ],
                [
                    'role' => 'user',
                    'content' => $prompt
                ]
            ],
            'max_tokens' => 500,
            'temperature' => 0.7,
            'top_p' => 1,
            'frequency_penalty' => 0,
            'presence_penalty' => 0
        ];
        
        return $this->makeRequest($data);
    }
    // NOTE - Datakult: that is the function that is used to generate the monologue
    // you can tweak it how u like 

    private function buildMonologuePrompt($headline, $context) {
        $prompt = "Create a monologue for a streamer to read about this news headline:\n\n";
        $prompt .= "Headline: \"$headline\"\n\n";
        
        if (!empty($context)) {
            $prompt .= "Additional context: $context\n\n";
        }
        
        $prompt .= "Requirements:\n";
        $prompt .= "1. First Section - News Summary:\n";
        $prompt .= "   - Provide a concise, factual summary of the news story\n";
        $prompt .= "   - Include key details and context\n";
        $prompt .= "   - Keep it clear and informative\n\n";
        
        $prompt .= "2. Second Section - Hot Take:\n";
        $prompt .= "   - After a clear pause, transform the story into a twisted, delightfully absurd and cynical rant\n";
        $prompt .= "   - Make it funny and cocky, like a news anchor's monologue\n";
        $prompt .= "   - Include modern pop culture references\n";
        $prompt .= "   - Add personality and character to the delivery\n";
        $prompt .= "   - Make it engaging for a live streaming audience\n\n";
        
        $prompt .= "Format:\n";
        $prompt .= "- Keep the total length between 60-90 seconds when read aloud\n";
        $prompt .= "- Use natural speech patterns with appropriate pauses\n";
        $prompt .= "- Clearly separate the summary and hot take sections\n";
        $prompt .= "- End with a thought-provoking question or call to action for chat engagement\n\n";
        
        $prompt .= "Generate the monologue now:";
        
        return $prompt;
    }
    
    private function makeRequest($data) {
        if (empty($this->apiKey)) {
            throw new Exception('OpenAI API key is not set');
        }
        
        $headers = [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->apiKey
        ];
        
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $this->apiUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_USERAGENT => 'StreamOverlay/1.0'
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            error_log("OpenAI cURL Error: " . $error);
            throw new Exception('cURL Error: ' . $error);
        }
        
        if ($httpCode !== 200) {
            $errorData = json_decode($response, true);
            $errorMessage = 'HTTP Error ' . $httpCode;
            
            if ($errorData && isset($errorData['error']['message'])) {
                $errorMessage .= ': ' . $errorData['error']['message'];
            } else {
                $errorMessage .= ': ' . $response;
            }
            
            error_log("OpenAI API Error: " . $errorMessage);
            throw new Exception($errorMessage);
        }
        
        $responseData = json_decode($response, true);
        
        if (!$responseData) {
            error_log("OpenAI Invalid JSON Response: " . $response);
            throw new Exception('Invalid JSON response from OpenAI API');
        }
        
        if (isset($responseData['error'])) {
            error_log("OpenAI API Error: " . $responseData['error']['message']);
            throw new Exception('OpenAI API Error: ' . $responseData['error']['message']);
        }
        
        if (!isset($responseData['choices'][0]['message']['content'])) {
            error_log("OpenAI Invalid Response Structure: " . json_encode($responseData));
            throw new Exception('Invalid response structure from OpenAI API');
        }
        
        return [
            'success' => true,
            'monologue' => trim($responseData['choices'][0]['message']['content']),
            'usage' => $responseData['usage'] ?? null,
            'model' => $responseData['model'] ?? 'unknown'
        ];
    }
    
    public function testConnection() {
        try {
            if (empty($this->apiKey)) {
                throw new Exception('OpenAI API key is not set');
            }
            
            $testData = [
                'model' => 'gpt-3.5-turbo',
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => 'Say "API connection successful" in exactly those words.'
                    ]
                ],
                'max_tokens' => 10,
                'temperature' => 0
            ];
            
            $result = $this->makeRequest($testData);
            return $result['success'];
        } catch (Exception $e) {
            error_log('OpenAI Test Connection Error: ' . $e->getMessage());
            return false;
        }
    }
    
    public function getUsageStats() {
        return [
            'api_key_set' => !empty($this->apiKey),
            'api_endpoint' => $this->apiUrl,
            'model' => 'gpt-3.5-turbo'
        ];
    }
}
?>
