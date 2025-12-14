mod config;
mod handlers;
mod models;
mod repository;
mod middleware;

use axum::{
    routing::{get, post},
    Router,
};
use std::net::SocketAddr;
use tower_http::trace::TraceLayer;

#[tokio::main]
async fn main() {
    // Инициализация логирования
    tracing_subscriber::fmt::init();

    // Загрузка переменных (через .env или дефолтные в config.rs)
    let db_pool = config::init_db().await;
    let redis_client = config::init_redis();

    // Миграция БД (создаем таблицу, если нет)
    sqlx::query(r#"
        CREATE TABLE IF NOT EXISTS iss_data (
            id SERIAL PRIMARY KEY,
            latitude DOUBLE PRECISION NOT NULL,
            longitude DOUBLE PRECISION NOT NULL,
            visibility TEXT NOT NULL,
            fetched_at TIMESTAMPTZ NOT NULL
        );
    "#)
    .execute(&db_pool)
    .await
    .expect("Failed to run migrations");

    let state = config::AppState { 
        db: db_pool,
        redis: redis_client 
    };

    // Роутинг (ТЗ: слои routes)
    let app = Router::new()
        .route("/api/iss", post(handlers::create_iss_record))
        .route("/api/iss/latest", get(handlers::get_iss_records))
        // Добавляем Middleware Rate-Limit (ТЗ)
        .layer(axum::middleware::from_fn_with_state(state.clone(), middleware::rate_limit_middleware))
        .layer(TraceLayer::new_for_http())
        .with_state(state);

    let addr = SocketAddr::from(([127, 0, 0, 1], 3000));
    println!("listening on {}", addr);
    let listener = tokio::net::TcpListener::bind(addr).await.unwrap();
    axum::serve(listener, app).await.unwrap();
}