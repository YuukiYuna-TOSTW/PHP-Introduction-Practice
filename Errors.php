<?php
// Throw Error
$someCondition = false; // Inisialisasi variabel agar tidak undefined
if ($someCondition) {
    throw new Exception('Data format error');
}

// Catch the Error
// Inisialisasi objek dan variabel agar tidak undefined
class DB {
    public function checkData($data) {
        if ($data !== 'valid') {
            throw new Exception('Data format error');
        }
        return true;
    }
}

$db = new DB();
$data = 'invalid'; // Contoh data, ubah sesuai kebutuhan

try {
    $db->checkData($data);
} catch (Exception $e) {
    echo $e->getMessage();
}