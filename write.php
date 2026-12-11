<?php
require_once __DIR__.'/common.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: input.php'); exit; }
$name = trim((string)($_POST['name'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$comment1 = trim((string)($_POST['comment1'] ?? ''));
$comment2 = trim((string)($_POST['comment2'] ?? ''));
if ($name==='' || strlen($name)>240 || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>120 || strlen($comment1)>2000 || strlen($comment2)>2000) {
 http_response_code(400); exit('基本情報または自由記述が不正です。');
}
$answers = [];
foreach ($questions as $id=>$q) {
 $value = (string)($_POST[$id] ?? '');
 if (!in_array($value, ['1','2','3','4','5','NA'], true)) {http_response_code(400);exit('未回答または不正な設問があります：'.h($id));}
 $answers[]=$value;
}
$path=__DIR__.'/data/answers_30q.csv';
$fp=fopen($path,'a+');
if (!$fp) {http_response_code(500);exit('CSVを開けません。dataフォルダの書込権限を確認してください。');}
if (!flock($fp,LOCK_EX)) {fclose($fp);http_response_code(500);exit('保存できませんでした。');}
$stat=fstat($fp);
$ok=true;
if ($stat['size']===0) $ok=fputcsv($fp,array_merge(['日時','名前','メール'],array_keys($questions),['自由記述1','自由記述2']))!==false;
if ($ok) $ok=fputcsv($fp,array_merge([date('Y-m-d H:i:s'),safe_csv($name),safe_csv($email)],$answers,[safe_csv($comment1),safe_csv($comment2)]))!==false;
flock($fp,LOCK_UN);fclose($fp);
if (!$ok) {http_response_code(500);exit('保存に失敗しました。');}
page_start('回答完了'); ?>
<section class="card"><h1>回答を保存しました</h1><p>30問の回答をCSVに追加しました。</p><div class="actions"><a class="btn" href="read.php">グラフ・集計を見る</a><a class="btn secondary" href="input.php">別のテスト回答を入力</a></div></section>
<?php page_end(); ?>
