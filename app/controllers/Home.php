<?php

class Home extends Controller
{   
    //dapat diakses tanpa login
    public function index()
    {   
        $data['produk_populer'] = $this->model('Home_model')->getPopularProduk(3);
        $data['page_title'] = 'home';
        $this->view('templates/header', $data);
        $this->view('home/index', $data);
        $this->view('templates/footer', $data);
    }

    public function chatHandler()
    {
        // URL Ngrok dari Kaggle (JANGAN LUPA DIUPDATE SETIAP RESTART KAGGLE)
        // Ingat tambahkan /chat di belakangnya
        $kaggle_url = "https://unlubricative-dwight-severe.ngrok-free.dev/chat"; 

        $user_message = $_POST['user_message'] ?? '';
        
        if (empty($user_message)) {
            echo json_encode(['status' => 'error', 'message' => 'Pesan kosong']);
            return;
        }

        // Persiapkan data JSON
        $payload = json_encode(['message' => $user_message]);

        // Setup cURL
        $ch = curl_init($kaggle_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Content-Length: ' . strlen($payload)
        ));

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // Kirim balik ke Frontend (JavaScript)
        if ($http_code == 200) {
            $result = json_decode($response, true);
            echo json_encode(['status' => 'success', 'response' => $result['response']]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghubungi AI']);
        }
    }
}
