use serde::{Deserialize, Serialize};
use validator::Validate;
use chrono::{DateTime, Utc};

// DTO для входных данных с валидацией
#[derive(Debug, Deserialize, Validate)]
pub struct IssDataInput {
    #[validate(range(min = -90.0, max = 90.0, message = "Latitude must be between -90 and 90"))]
    pub latitude: f64,
    #[validate(range(min = -180.0, max = 180.0, message = "Longitude must be between -180 and 180"))]
    pub longitude: f64,
    pub visibility: String,
}

// Модель для БД
#[derive(Debug, Serialize, sqlx::FromRow)]
pub struct IssRecord {
    pub id: i32,
    pub latitude: f64,
    pub longitude: f64,
    pub visibility: String,
    pub fetched_at: DateTime<Utc>, // Исправили на Utc как просили в ТЗ
}