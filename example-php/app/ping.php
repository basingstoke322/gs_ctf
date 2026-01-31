<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Пинг IP</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
        }

        .container {
            width: 100%;
            max-width: 600px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            padding: 30px 40px;
            margin: 30px;
        }

        h1 {
            text-align: center;
            color: #333;
            font-weight: 600;
            margin-bottom: 20px;
            font-size: 2rem;
            letter-spacing: -0.5px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 16px;
            margin-bottom: 24px;
        }

        label {
            font-weight: 500;
            color: #444;
            font-size: 0.95rem;
        }

        input[type="text"] {
            padding: 12px 16px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.2s;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #007BFF;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
        }

        button {
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px 20px;
            font-size: 16px;
            cursor: pointer;
            font-weight: 500;
            transition: background 0.2s;
        }

        button:hover {
            background-color: #0056b3;
        }

        pre {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 16px;
            border: 1px solid #e9ecef;
            color: #333;
            font-family: 'Consolas', 'Courier New', monospace;
            white-space: pre-wrap;
            word-wrap: break-word;
            margin: 0;
            font-size: 0.9rem;
            max-height: 300px;
            overflow-y: auto;
        }

        .nav {
            text-align: center;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .nav a {
            margin: 0 12px;
            text-decoration: none;
            color: #007BFF;
            font-weight: 500;
            font-size: 15px;
        }

        .nav a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>ping</h1>
        <form method="GET">
            <label for="ip">IP-адрес или домен</label>
            <input type="text" name="ip" id="ip" placeholder="Пример: 8.8.8.8 или google.com"
                value="<?= htmlspecialchars($_GET['ip'] ?? '') ?>">
            <button type="submit">Пинг</button>
        </form>

        <?php if (isset($_GET['ip']) && $_GET['ip'] !== ''): ?>
            <pre>
                <?php
                $ip = $_GET['ip'];
                # fix CMDi
                $bad_sym = [";", "|", "&&", " "];
                $safe_ip = str_replace($bad_sym, "", $ip);
                echo shell_exec("ping -c 1 $safe_ip");
                ?>
            </pre>
        <?php endif; ?>

        <div class="nav">
            <a href="ping.php">ping</a>
            <a href="files.php">files</a>
        </div>
    </div>
</body>

</html>