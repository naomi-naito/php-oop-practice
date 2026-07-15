<?php
echo "ユーザー管理プログラム<br><br>";
Class User
{
    public string $name;
    public int $age;
    public function __construct(string $name, int $age)
    {
        $this->name=$name;
        $this->age=$age;
    }
    public function introduce():string
    {
        return "こんにちは、私は".$this->name."です。".$this->age."歳です。<br>";
    }
    public function isAdult():string
    {
        if ($this->age >= 18) {
            return $this->name."さんは成人です。<br>";
        } elseif ($this->age < 18) {
            return $this->name."さんは未成年です。<br>";
        }
    }
}
echo"自己紹介<br><br>";
$user1 = new User("田中太郎", 25);
$user2 = new User("佐藤花子", 17);
$user3 = new User("鈴木一郎", 30);
echo $user1->introduce();
echo $user2->introduce();
echo $user3->introduce();

echo"<br>成人判定<br><br>";
echo $user1->isAdult();
echo $user2->isAdult();
echo $user3->isAdult();
