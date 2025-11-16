<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Опитування про кіноперегляд</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Опитування про кіноперегляд</h1>
        
        <?php
        // Створюємо папку для результатів
        $results_dir = 'results';
        if (!file_exists($results_dir)) {
            mkdir($results_dir, 0777, true);
        }

        // Обробка форми
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $name = htmlspecialchars($_POST['name']);
            $email = htmlspecialchars($_POST['email']);
            $favorite_genre = htmlspecialchars($_POST['favorite_genre']);
            $movies_per_month = htmlspecialchars($_POST['movies_per_month']);
            $preferred_platform = htmlspecialchars($_POST['preferred_platform']);
            $cinema_visits = isset($_POST['cinema_visits']) ? htmlspecialchars($_POST['cinema_visits']) : 'Ні';
            $recommendations = htmlspecialchars($_POST['recommendations']);
            
            $current_datetime = date('Y-m-d_H-i-s');
            
            $survey_data = array(
                'name' => $name,
                'email' => $email,
                'favorite_genre' => $favorite_genre,
                'movies_per_month' => $movies_per_month,
                'preferred_platform' => $preferred_platform,
                'cinema_visits' => $cinema_visits,
                'recommendations' => $recommendations,
                'submission_time' => date('Y-m-d H:i:s')
            );
            
            $filename = "$results_dir/survey_{$current_datetime}.json";
            
            if (file_put_contents($filename, json_encode($survey_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
                echo "<div class='success-message'>";
                echo "<h2>Дякуємо за участь в опитуванні, $name!</h2>";
                echo "<p>Ваші відповіді були успішно збережені.</p>";
                echo "<p>Час заповнення форми: " . date('d.m.Y H:i:s') . "</p>";
                echo "</div>";
            } else {
                echo "<div class='error-message'>";
                echo "<p>Помилка збереження даних. Спробуйте ще раз.</p>";
                echo "</div>";
            }
        }
        ?>
        
        <form method="post" action="">
            <div class="form-group">
                <label for="name">Ім'я:</label>
                <input type="text" id="name" name="name" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="favorite_genre">Ваш улюблений жанр фільмів:</label>
                <select id="favorite_genre" name="favorite_genre" required>
                    <option value="">Оберіть жанр</option>
                    <option value="comedy">Комедія</option>
                    <option value="drama">Драма</option>
                    <option value="action">Екшн</option>
                    <option value="horror">Жахи</option>
                    <option value="sci-fi">Наукова фантастика</option>
                    <option value="fantasy">Фентезі</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="movies_per_month">Скільки фільмів ви переглядаєте в місяць?</label>
                <select id="movies_per_month" name="movies_per_month" required>
                    <option value="">Оберіть кількість</option>
                    <option value="1-3">1-3</option>
                    <option value="4-6">4-6</option>
                    <option value="7-10">7-10</option>
                    <option value="10+">Більше 10</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Яку платформу ви використовуєте для перегляду фільмів?</label>
                <div class="checkbox-group">
                    <label><input type="radio" name="preferred_platform" value="netflix" required> Netflix</label>
                    <label><input type="radio" name="preferred_platform" value="megogo"> Megogo</label>
                    <label><input type="radio" name="preferred_platform" value="cinema"> Кінотеатр</label>
                    <label><input type="radio" name="preferred_platform" value="other"> Інше</label>
                </div>
            </div>
            
            <div class="form-group">
                <label>Чи відвідуєте ви кінотеатри?</label>
                <div class="checkbox-group">
                    <label><input type="radio" name="cinema_visits" value="Так" required> Так</label>
                    <label><input type="radio" name="cinema_visits" value="Ні"> Ні</label>
                </div>
            </div>
            
            <div class="form-group">
                <label for="recommendations">Які фільми ви рекомендуєте до перегляду?</label>
                <textarea id="recommendations" name="recommendations" rows="4" placeholder="Напишіть назви фільмів, які ви рекомендуєте..."></textarea>
            </div>
            
            <button type="submit">Надіслати відповіді</button>
        </form>
    </div>

    <script src="js/script.js"></script>
</body>
</html>