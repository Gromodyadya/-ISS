<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Космический Дашборд "Кассиопея"</title>
    <!-- Подключаем Bootstrap для красоты -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* ТЗ п. 1.4: CSS-визуализация и п. 1.2: Анимация */
        body {
            background-color: #0f172a; /* Космический темный */
            color: #e2e8f0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .glass-panel {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
            /* Анимация появления */
            animation: slideIn 0.8s ease-out;
        }

        .table-custom {
            color: #fff;
        }
        .table-custom th {
            background-color: rgba(51, 65, 85, 0.8);
            color: #94a3b8;
            border: none;
        }
        .table-custom td {
            border-bottom: 1px solid #334155;
            vertical-align: middle;
        }

        /* Анимация строк таблицы */
        .table-row-anim {
            opacity: 0;
            animation: fadeInRow 0.5s forwards;
        }
        /* Задержка для каждой строки, чтобы появлялись по очереди */
        @for ($i = 1; $i <= 15; $i++)
            tr:nth-child({{ $i }}) { animation-delay: {{ $i * 0.05 }}s; }
        @endfor

        @keyframes slideIn {
            from { transform: translateY(-20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        @keyframes fadeInRow {
            from { opacity: 0; transform: translateX(-10px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: bold;
        }
        .status-day { background-color: #10b981; color: #fff; box-shadow: 0 0 10px #10b981; }
        .status-night { background-color: #3b82f6; color: #fff; box-shadow: 0 0 10px #3b82f6; }
    </style>
</head>
<body>

<div class="container py-5">
    <!-- Заголовок -->
    <div class="glass-panel text-center">
        <h1 class="display-5 fw-bold">🚀 Система мониторинга ISS</h1>
        <p class="text-muted">Данные поступают из Rust-микросервиса</p>
    </div>

    <!-- Фильтры и Поиск (ТЗ п. 1.5, 1.6) -->
    <div class="glass-panel">
        <form method="GET" action="/" class="row g-3 align-items-end">
            
            <!-- Поиск -->
            <div class="col-md-4">
                <label class="form-label">🔍 Поиск</label>
                <input type="text" name="search" class="form-control bg-dark text-white border-secondary" 
                       placeholder="Широта, долгота или видимость..." value="{{ $search }}">
            </div>

            <!-- Сортировка: Колонка -->
            <div class="col-md-3">
                <label class="form-label">Сортировать по</label>
                <select name="sort_by" class="form-select bg-dark text-white border-secondary">
                    <option value="fetched_at" {{ $sortBy == 'fetched_at' ? 'selected' : '' }}>Дата получения</option>
                    <option value="latitude" {{ $sortBy == 'latitude' ? 'selected' : '' }}>Широта</option>
                    <option value="longitude" {{ $sortBy == 'longitude' ? 'selected' : '' }}>Долгота</option>
                    <option value="visibility" {{ $sortBy == 'visibility' ? 'selected' : '' }}>Видимость</option>
                </select>
            </div>

            <!-- Сортировка: Порядок -->
            <div class="col-md-3">
                <label class="form-label">Порядок</label>
                <select name="sort_order" class="form-select bg-dark text-white border-secondary">
                    <option value="desc" {{ $sortOrder == 'desc' ? 'selected' : '' }}>По убыванию (9-0)</option>
                    <option value="asc" {{ $sortOrder == 'asc' ? 'selected' : '' }}>По возрастанию (0-9)</option>
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Применить</button>
            </div>
        </form>
    </div>

    <!-- Таблица данных -->
    <div class="glass-panel">
        <table class="table table-custom table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Широта (Lat)</th>
                    <th>Долгота (Long)</th>
                    <th>Видимость</th>
                    <th>Время (UTC)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($records as $record)
                    <tr class="table-row-anim">
                        <td>#{{ $record->id }}</td>
                        <td>{{ number_format($record->latitude, 4) }}</td>
                        <td>{{ number_format($record->longitude, 4) }}</td>
                        <td>
                            @if(strtolower(trim($record->visibility)) == 'daylight')
                                <span class="status-badge status-day">☀️ День</span>
                            @else
                                <span class="status-badge status-night">🌙 Ночь/Тень</span>
                            @endif
                        </td>
                        <td>{{ \Carbon\Carbon::parse($record->fetched_at)->format('d.m.Y H:i:s') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Данных пока нет. Запустите Rust-сервис!</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        <!-- Пагинация -->
        <div class="d-flex justify-content-center mt-3">
            {{ $records->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

</body>
</html>