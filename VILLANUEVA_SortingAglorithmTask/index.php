<!DOCTYPE html>
<html>
<head>
    <title>Bubble Sort Program</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark text-light">

<div class="container mt-5">
    <div class="card shadow-lg bg-secondary text-light p-4">
        <h2 class="text-center mb-4">Bubble Sort in PHP</h2>

        <form method="post" action="">
            <div class="mb-3">
                <label class="form-label">Enter numbers (comma separated):</label>
                <input type="text" class="form-control" name="numbers" required placeholder="Example: 9,2,7,4,3">
            </div>

            <div class="mb-3">
                <label class="form-label">Select Order:</label><br>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="order" value="asc" required>
                    <label class="form-check-label">Ascending</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="order" value="desc" required>
                    <label class="form-check-label">Descending</label>
                </div>
            </div>

            <button class="btn btn-info w-100">Sort</button>
        </form>
    </div>

    <?php

    function bubbleSort($arr, $order)
    {
        $n = count($arr);
        $swaps = 0;

        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = 0; $j < $n - $i - 1; $j++) {

                if ($order == "asc") {
                    if ($arr[$j] > $arr[$j + 1]) {
                        $temp = $arr[$j];
                        $arr[$j] = $arr[$j + 1];
                        $arr[$j + 1] = $temp;
                        $swaps++;
                    }
                } else {
                    if ($arr[$j] < $arr[$j + 1]) {
                        $temp = $arr[$j];
                        $arr[$j] = $arr[$j + 1];
                        $arr[$j + 1] = $temp;
                        $swaps++;
                    }
                }
            }
        }
        
        return [$arr, $swaps];
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $numbers = explode(",", $_POST["numbers"]);
        $numbers = array_map('intval', $numbers);

        $order = $_POST["order"];
        $original = $numbers;

        list($sorted, $swaps) = bubbleSort($numbers, $order);

        echo '<div class="card shadow-lg bg-secondary text-light mt-4 p-3">';
        echo "<h5>Results:</h5>";
        echo "Original Array: <strong>[" . implode(", ", $original) . "]</strong><br>";
        echo "Sorted ($order): <strong>[" . implode(", ", $sorted) . "]</strong><br>";
        echo "Total Swaps: <strong>$swaps</strong><br>";
        echo "</div>";
    }
    ?>

</div>

</body>
</html>
