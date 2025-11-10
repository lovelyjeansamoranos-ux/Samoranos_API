<?php
session_start();

// Enable CORS if needed
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

class JokeAPI {
    private $api_url = 'https://v2.jokeapi.dev/joke/Any?safe-mode';
    
    public function fetchJoke() {
        try {
            // Initialize cURL session
            $ch = curl_init();
            
            // Set cURL options
            curl_setopt_array($ch, [
                CURLOPT_URL => $this->api_url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 10,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_USERAGENT => 'Blissful Brews Joke Fetcher 1.0'
            ]);
            
            // Execute the request
            $response = curl_exec($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            
            // Check for cURL errors
            if (curl_errno($ch)) {
                throw new Exception('cURL Error: ' . curl_error($ch));
            }
            
            curl_close($ch);
            
            // Check HTTP status code
            if ($http_code !== 200) {
                throw new Exception('API responded with status: ' . $http_code);
            }
            
            // Parse JSON response
            $data = json_decode($response, true);
            
            // Validate response structure
            if (!$data || !isset($data['type'])) {
                throw new Exception('Invalid API response format');
            }
            
            // Update jokes count in session
            if (!isset($_SESSION['jokes_loaded'])) {
                $_SESSION['jokes_loaded'] = 0;
            }
            $_SESSION['jokes_loaded']++;
            
            // Return success response
            return [
                'success' => true,
                'data' => $data,
                'jokes_loaded' => $_SESSION['jokes_loaded'],
                'timestamp' => date('H:i:s')
            ];
            
        } catch (Exception $e) {
            // Return error response
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'jokes_loaded' => $_SESSION['jokes_loaded'] ?? 0,
                'timestamp' => date('H:i:s')
            ];
        }
    }
    
    public function getJokesCount() {
        return $_SESSION['jokes_loaded'] ?? 0;
    }
    
    public function resetCounter() {
        $_SESSION['jokes_loaded'] = 0;
        return ['success' => true, 'message' => 'Counter reset successfully'];
    }
}

// Handle API requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jokeAPI = new JokeAPI();
    $action = $_POST['action'] ?? 'fetch';
    
    switch ($action) {
        case 'fetch':
            $result = $jokeAPI->fetchJoke();
            break;
            
        case 'get_count':
            $result = [
                'success' => true,
                'jokes_loaded' => $jokeAPI->getJokesCount()
            ];
            break;
            
        case 'reset':
            $result = $jokeAPI->resetCounter();
            break;
            
        default:
            $result = [
                'success' => false,
                'error' => 'Unknown action'
            ];
    }
    
    echo json_encode($result);
    exit;
}

// Handle GET request for initial joke load
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'fetch') {
    $jokeAPI = new JokeAPI();
    $result = $jokeAPI->fetchJoke();
    echo json_encode($result);
    exit;
}
?>