<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>PHP基礎編</title>
</head>

<body>
    <p>
        
<?php
// 独自ソート関数
function sort_2way(&$array, $order){
    if ($order == TRUE) {
            sort($array);   // 昇順にソート
        } else {
            rsort($array);  // 降順にソート
        }

        foreach ($array as $value) {
            echo $value . "<br>";
        }
    }

// ソートする配列
$nums = [15, 4, 18, 23, 10];

// 昇順にソート
echo "昇順にソートします。<br>";
sort_2way($nums, TRUE);

// 降順にソート
echo "降順にソートします。<br>";
sort_2way($nums, FALSE);

?>

    </p>
</body>

</html>
