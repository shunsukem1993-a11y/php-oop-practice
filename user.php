<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ユーザー管理プログラム</title>
</head>
<body>
<?php
class User
{
// プロパティ
    public string $name;
    public int $age;
// コンストラクタを定義
    public function __construct(string $name, int $age)
    {
        $this->name = $name;
        $this->age = $age;
    }
// メソッド(処理)
public function introduce(): string
{
    //自己紹介文を生成
    return "こんにちは、私の名前は" . $this->name . "です。" . $this->age . "歳です。";
}

public function isAdult(): string
{
    // 成人かどうかを判定
    return $this->name . "は" . ($this->age >= 18 ? "成人です" : "未成年です");
}
}
// インスタンスを作成
$user1 = new User("山田太郎", 25);
$user2 = new User("佐藤花子", 17);
$user3 = new User("鈴木一郎", 30);
// 自己紹介と成人判定を表示
echo "<h1>自己紹介</h1>";
echo "<p>" . $user1->introduce() . "</p>";
echo "<p>" . $user2->introduce() . "</p>";
echo "<p>" . $user3->introduce() . "</p>";
echo "<h1>成人判定</h1>";
echo "<p>" . $user1->isAdult() . "</p>";
echo "<p>" . $user2->isAdult() . "</p>";
echo "<p>" . $user3->isAdult() . "</p>";
?>
</body>
</html>