<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Новый пользователь зарегистрирован</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f4f5f7;
            color: #333333;
            margin: 0;
            padding: 0;
            -webkit-text-size-adjust: none;
            -ms-text-size-adjust: none;
        }
        .wrapper {
            width: 100%;
            background-color: #f4f5f7;
            padding: 40px 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border: 1px solid #e1e4e8;
        }
        .header {
            background-color: #4f46e5; /* Индиго/Фиолетовый */
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            color: #ffffff;
            font-size: 20px;
            margin: 0;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 16px;
            line-height: 24px;
            margin-bottom: 24px;
            color: #1a1a1a;
        }
        .card {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 24px;
        }
        .data-row {
            margin-bottom: 12px;
        }
        .data-row:last-child {
            margin-bottom: 0;
        }
        .label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #64748b;
            margin-bottom: 4px;
            font-weight: 700;
        }
        .value {
            font-size: 15px;
            color: #0f172a;
            font-weight: 500;
        }
        .value-code {
            font-family: 'Courier New', Courier, monospace;
            font-size: 14px;
            background-color: #cbd5e1;
            padding: 2px 6px;
            border-radius: 4px;
            color: #334155;
            display: inline-block;
        }
        .footer {
            text-align: center;
            padding: 0 30px 30px 30px;
            font-size: 12px;
            color: #94a3b8;
        }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="container">
        <!-- Шапка письма -->
        <div class="header">
            <h1>Регистрация в системе</h1>
        </div>

        <!-- Основной контент -->
        <div class="content">
            <p class="greeting">Привет, Администратор!<br>В системе успешно зарегистрировался новый пользователь.</p>

            <!-- Карточка с данными -->
            <div class="card">
                <div class="data-row">
                    <div class="label">ID Пользователя (UUID)</div>
                    <div class="value-code">{{ $user->id }}</div>
                </div>
                <div class="data-row" style="margin-top: 16px;">
                    <div class="label">Email адрес</div>
                    <div class="value" style="color: #4f46e5; font-weight: bold;">{{ $user->email }}</div>
                </div>
            </div>
        </div>

        <!-- Подвал письма -->
        <div class="footer">
            <p>Это автоматическое уведомление платформы.<br>&copy; {{ date('Y') }} Ваша Компания. Все права защищены.</p>
        </div>
    </div>
</div>
</body>
</html>
