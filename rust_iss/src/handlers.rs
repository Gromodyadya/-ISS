use axum::{
    extract::{State, Json},
    http::StatusCode,
};
use crate::config::AppState;
use crate::models::IssDataInput;
use crate::repository::IssRepository;
use validator::Validate;

// Хендлер записи данных
pub async fn create_iss_record(
    State(state): State<AppState>,
    Json(payload): Json<IssDataInput>,
) -> Result<impl axum::response::IntoResponse, (StatusCode, String)> {
    
    // 1. Валидация (ТЗ: "валидация в виде отдельных классов")
    if let Err(e) = payload.validate() {
        return Err((StatusCode::BAD_REQUEST, format!("Validation error: {}", e)));
    }

    // 2. Обращение к репозиторию (ТЗ: "работа с БД только в репозиториях")
    match IssRepository::save_record(&state.db, payload).await {
        Ok(record) => Ok(Json(record)),
        Err(e) => Err((StatusCode::INTERNAL_SERVER_ERROR, e.to_string())),
    }
}

pub async fn get_iss_records(
    State(state): State<AppState>,
) -> Result<impl axum::response::IntoResponse, (StatusCode, String)> {
    match IssRepository::get_last_records(&state.db, 10).await {
        Ok(records) => Ok(Json(records)),
        Err(e) => Err((StatusCode::INTERNAL_SERVER_ERROR, e.to_string())),
    }
}