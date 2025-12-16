<?php
header('Content-Type: application/json');

// Handle both JSON and FormData requests
$userMessage = '';
$hasImage = false;
$imagePath = '';

// Check if this is a file upload (multipart/form-data)
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $hasImage = true;
    
    // Get message from POST
    $userMessage = isset($_POST['message']) ? strtolower(trim($_POST['message'])) : '';
    
    // Optional: Save the image (for now, we'll just acknowledge it)
    // You can implement actual file saving if needed
    $imagePath = $_FILES['image']['name'];
    
} else {
    // Regular JSON request
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['message'])) {
        echo json_encode(['reply' => 'Error: No message provided']);
        exit;
    }
    
    $userMessage = strtolower(trim($data['message']));
}

// Load Knowledge Base
require_once __DIR__ . '/../config/chatbot_data.php';

$reply = "";

// 0. Handle Image Upload First
if ($hasImage) {
    $reply = "Terima kasih sudah mengirim gambar! 🖼️<br><br>";
    $reply .= "Saya melihat Anda mengirimkan gambar desain. ";
    
    // Check if there's accompanying text
    if (!empty($userMessage) && $userMessage !== 'gambar terlampir') {
        $reply .= "Untuk pertanyaan \"" . htmlspecialchars($userMessage) . "\", ";
    }
    
    $reply .= "Saya bisa membantu Anda dengan:<br>";
    $reply .= "• Memberikan feedback desain<br>";
    $reply .= "• Menyarankan perbaikan<br>";
    $reply .= "• Merekomendasikan layanan yang sesuai<br><br>";
    $reply .= "Silakan ceritakan lebih detail, apa yang ingin Anda tanyakan tentang desain ini?";
    
    echo json_encode(['reply' => $reply]);
    exit;
}

// 1. Check for Greetings
foreach ($chatbotData['general_responses']['greeting']['keywords'] as $keyword) {
    if (strpos($userMessage, $keyword) !== false) {
        $reply = $chatbotData['general_responses']['greeting']['answer'];
        break;
    }
}

// 2. Check for Thanks
if (empty($reply)) {
    foreach ($chatbotData['general_responses']['thanks']['keywords'] as $keyword) {
        if (strpos($userMessage, $keyword) !== false) {
            $reply = $chatbotData['general_responses']['thanks']['answer'];
            break;
        }
    }
}

// 3. Check for Bye
if (empty($reply)) {
    foreach ($chatbotData['general_responses']['bye']['keywords'] as $keyword) {
        if (strpos($userMessage, $keyword) !== false) {
            $reply = $chatbotData['general_responses']['bye']['answer'];
            break;
        }
    }
}

// 4. Intent Detection: "Harga", "Biaya", "Price"
if (empty($reply)) {
    $priceKeywords = ['harga', 'biaya', 'ongkos', 'tarif', 'price', 'cost'];
    $isAskingPrice = false;
    foreach ($priceKeywords as $pk) {
        if (strpos($userMessage, $pk) !== false) {
            $isAskingPrice = true;
            break;
        }
    }

    if ($isAskingPrice) {
        // Find if they are asking about a specific service
        $foundService = false;
        foreach ($chatbotData['services'] as $service) {
            foreach ($service['keywords'] as $sk) {
                if (strpos($userMessage, $sk) !== false) {
                    $reply = "Harga untuk **" . $service['name'] . "** adalah " . $service['price'] . ".<br>" . $service['desc'];
                    $foundService = true;
                    break 2;
                }
            }
        }

        // If asking price but not specific service, list all
        if (!$foundService) {
            $reply = "Berikut adalah daftar harga layanan kami:<br><ul style='margin-bottom:0; padding-left:20px;'>";
            foreach ($chatbotData['services'] as $service) {
                $reply .= "<li><b>" . $service['name'] . "</b>: " . $service['price'] . "</li>";
            }
            $reply .= "</ul>";
        }
    }
}

// 5. Intent Detection: "Rekomendasi", "Saran"
if (empty($reply)) {
    $recKeywords = ['rekomendasi', 'saran', 'cocok'];
    foreach ($recKeywords as $rk) {
        if (strpos($userMessage, $rk) !== false) {
            $reply = "Tentu! Untuk memberikan rekomendasi terbaik, boleh saya tahu kebutuhan Anda untuk apa? (Misal: untuk branding bisnis, promosi acara, atau sosial media?)";
            break;
        }
    }
}

// 6. Check FAQs
if (empty($reply)) {
    foreach ($chatbotData['faqs'] as $faq) {
        foreach ($faq['keywords'] as $keyword) {
            if (strpos($userMessage, $keyword) !== false) {
                $reply = $faq['answer'];
                break 2;
            }
        }
    }
}

// 7. Check Services (general inquiry about a service without saying "price")
if (empty($reply)) {
    foreach ($chatbotData['services'] as $service) {
        foreach ($service['keywords'] as $keyword) {
            if (strpos($userMessage, $keyword) !== false) {
                $reply = "Layanan **" . $service['name'] . "**:<br>" . $service['desc'] . "<br>Harga: " . $service['price'];
                break 2;
            }
        }
    }
}

// 8. Default Response
if (empty($reply)) {
    $reply = $chatbotData['general_responses']['default']['answer'];
}

// Simulate typing delay for realism (optional)
// usleep(500000); // 0.5 seconds

echo json_encode(['reply' => $reply]);
