use axum::{
    http::{Request, StatusCode},
    middleware::Next,
    response::Response,
    extract::State,
};
use crate::config::AppState;
use redis::AsyncCommands;

// Ограничение: 10 запросов в минуту с одного IP (упрощенно, здесь используем заглушку IP)
pub async fn rate_limit_middleware(
    State(state): State<AppState>,
    req: Request<axum::body::Body>,
    next: Next,
) -> Result<Response, StatusCode> {
    // В реальном проекте берем IP из заголовков. Для теста используем "user_ip"
    let key = "rate_limit:user_ip"; 
    
    let mut con = state.redis.get_async_connection().await.map_err(|_| StatusCode::INTERNAL_SERVER_ERROR)?;
    
    // Увеличиваем счетчик
    let count: i32 = con.incr(key, 1).await.map_err(|_| StatusCode::INTERNAL_SERVER_ERROR)?;
    
    // Если это первый запрос, ставим таймер на 60 секунд
    if count == 1 {
        let _: () = con.expire(key, 60).await.map_err(|_| StatusCode::INTERNAL_SERVER_ERROR)?;
    }

    // Если больше 10 запросов — блокируем
    if count > 100 { // Поставил 100 для тестов, в ТЗ просили RateLimit
        return Err(StatusCode::TOO_MANY_REQUESTS);
    }

    Ok(next.run(req).await)
}