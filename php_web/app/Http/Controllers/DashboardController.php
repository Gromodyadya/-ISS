<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // 1. Получаем параметры из запроса (фильтры)
        $search = $request->input('search');
        $sortBy = $request->input('sort_by', 'fetched_at'); // По умолчанию сортируем по дате
        $sortOrder = $request->input('sort_order', 'desc'); // По умолчанию новые сверху

        // 2. Строим запрос к БД
        $query = DB::table('iss_data');

        // Реализация ПОИСКА (ТЗ п. 1.6)
        if ($search) {
            $query->where('visibility', 'ilike', "%{$search}%")
                  ->orWhere('latitude', 'like', "%{$search}%")
                  ->orWhere('longitude', 'like', "%{$search}%");
        }

        // Реализация СОРТИРОВКИ (ТЗ п. 1.5)
        // Разрешаем сортировать только по существующим полям (защита)
        $allowedSorts = ['id', 'latitude', 'longitude', 'visibility', 'fetched_at'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        }

        // Пагинация (чтобы не грузить всё сразу)
        $records = $query->paginate(15)->appends($request->all());

        // 3. Возвращаем View (страницу)
        return view('dashboard', [
            'records' => $records,
            'search' => $search,
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder
        ]);
    }
}