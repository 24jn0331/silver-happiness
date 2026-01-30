<?php
// contact.php

// 1. POST送信されているか確認
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 2. データの取得（存在しない場合は空文字を入れる）
    $name    = $_POST['name'] ?? '';
    $email   = $_POST['email'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message = $_POST['message'] ?? '';
    $date    = date('Y-m-d H:i:s'); // 送信日時

    // 3. CSVに書き込むデータセットを作成
    $data = [$date, $name, $email, $subject, $message];

    // 4. CSVファイルを開く（'a'モードは追記モード）
    // Azure App Serviceでは、wwwroot直下に書き込み権限があるためこれで動作します
    $fp = fopen('contact_data.csv', 'a');
    
    if ($fp) {
        // 文字化け対策（Excelで開く場合などはBOMをつけると親切ですが今回はシンプルにします）
        // fputcsv関数でCSV形式として書き込み
        fputcsv($fp, $data);
        fclose($fp);
        
        // 5. 送信完了画面（またはトップページ）へリダイレクト
        // 送信成功したことをパラメータで渡してトップに戻る
        header('Location: index.html?status=success');
        exit;
    } else {
        echo "エラー: データを保存できませんでした。";
    }

} else {
    // POST以外でアクセスされた場合はトップへ戻す
    header('Location: index.html');
    exit;
}
?>