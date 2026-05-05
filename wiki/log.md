# Log

Append-only chronological record of ingests, queries, and maintenance operations.

<!-- Format:
## YYYY-MM-DD
- [ingest] source-name — notes
- [query] question asked — notes
- [lint] issues found/fixed
-->

## 2026-05-05
- [update] audit_site — SEO-оптимизация: title (58 символов), description с телефоном, keywords (9 слов), canonical, robots, OG, Twitter Card, Schema.org LocalBusiness + FAQPage, geo meta, favicon
- [update] audit_site — sitemap.xml обновлён: добавлена страница /audit/ с priority 0.9
- [update] d-s.pro — Яндекс.Вебмастер подключён: подтверждение через HTML-файл, sitemap.xml зарегистрирован
- [update] wiki — bot-vershina.md удалён (проект завершён), index.md обновлён, digital-service-site.md очищен от токенов

## 2026-05-02
- [ingest] 152-fz-checklist — создан чек-лист услуг по 152-ФЗ на основе data-sec.ru + опыта d-s.pro
- [update] d-s.pro — закрыты нарушения 152-ФЗ: политика, чекбокс, реквизиты, локализация, cookie
- [update] d-s.pro — подключена Яндекс.Метрика ID 109006508
- [update] d-s.pro — SEO: title, description, OG, robots.txt, sitemap.xml
- [update] d-s.pro — мобильное меню: бургер-кнопка с анимацией

## 2026-04-16
- [ingest] bot-vershina — создана wiki-страница по Telegram-боту ЖК Вершина
- [ingest] digital-service-site — создана wiki-страница по сайту d-s.pro
- [ingest] seo-optimizer — установлен скилл /seo-optimizer в ~/.claude/commands/
- [update] bot-vershina — улучшен по скиллу telegram-bot: инлайн-кнопки, FSM лиды, /help, split messages, Markdown
- [update] digital-service-site — сайт запущен на https://d-s.pro, выпущен SSL Let's Encrypt
