# Бот-консультант ЖК Вершина

## Описание
Telegram-бот консультант для застройщика ЖК «Вершина» (Уфа, Башкортостан).
Отвечает на вопросы о жилом комплексе на базе GPT-4o-mini, собирает лиды.

## Стек
- Python + aiogram 3.7.0
- OpenAI GPT-4o-mini
- SQLite (хранит историю диалогов и лиды)
- Хостинг: Amvera (cloud.amvera.ru) — работает 24/7

## Файлы
- `bot_vershina/bot.py` — основной файл бота
- `bot_vershina/requirements.txt` — зависимости
- `bot_vershina/.env` — секреты (TELEGRAM_TOKEN, OPENAI_API_KEY)

## Статус
✅ Работает на сервере Amvera 24/7

## Улучшения (апрель 2026, скилл telegram-bot)
- ✅ Инлайн-кнопки быстрых вопросов (цены, расположение, способы покупки, ход стройки)
- ✅ Кнопка «Оставить заявку» → FSM сбор телефона → запись в таблицу leads
- ✅ Команда /help
- ✅ Разбивка длинных сообщений (>4096 символов)
- ✅ Markdown форматирование ответов

## Ключевые решения
- DB_PATH = `/data/vershina.db` на сервере, `vershina.db` локально
- Модель переключена с gpt-4o на gpt-4o-mini (экономия)
- venv/ добавлен в .gitignore (решило проблему RAM на Amvera)

## Известные ошибки и решения
| Ошибка | Решение |
|--------|---------|
| ModuleNotFoundError: dotenv | Добавить python-dotenv в requirements.txt |
| Error 401 Incorrect API key | Обновить OPENAI_API_KEY в переменных Amvera |
| Error 429 insufficient_quota | Пополнить баланс OpenAI |
| TelegramConflictError | Убить локальный процесс Python |
| Insufficient RAM | Удалить venv/ из репозитория |
