<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>PHP基礎編</title>
</head>

<body>
    <p>
        
<?php
// 独自ソート関数 sort_2wey
function sort_2wey(&$array, $order)
{
    $count = count($array);

    // 配列の要素を順番に比較する
    for ($i = 0; $i < $count - 1; $i++) {
        for ($j = 0; $j < $count - 1 - $i; $j++) {

            // TRUEの場合は昇順
            if ($order == TRUE) {
                if ($array[$j] > $array[$j + 1]) {
                    $temp = $array[$j];
                    $array[$j] = $array[$j + 1];
                    $array[$j + 1] = $temp;
                }
            }

            // FALSEの場合は降順
            else {
                if ($array[$j] < $array[$j + 1]) {
                    $temp = $array[$j];
                    $array[$j] = $array[$j + 1];
                    $array[$j + 1] = $temp;
                }
            }
        }
    }
}

// ソートする配列
$nums = [15, 4, 18, 23, 10];

// 昇順にソート
echo "昇順にソートします。<br>";

sort_2wey($nums, TRUE);

foreach ($nums as $value) {
    echo $value . "<br>";
}

// 降順にソート
echo "降順にソートします。<br>";

sort_2wey($nums, FALSE);

foreach ($nums as $value) {
    echo $value . "<br>";
}
?>

    </p>
</body>

</html>