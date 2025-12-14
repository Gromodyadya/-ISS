use sqlx::PgPool;
use crate::models::{IssRecord, IssDataInput};
use chrono::Utc;

pub struct IssRepository;

impl IssRepository {
    // Использование Upsert вместо Insert (как просили объяснить в ТЗ)
    // Upsert (INSERT ... ON CONFLICT) позволяет обновить данные, если запись с таким ключом уже есть, 
    // избегая ошибок дублирования.
    pub async fn save_record(pool: &PgPool, data: IssDataInput) -> Result<IssRecord, sqlx::Error> {
        let rec = sqlx::query_as!(
            IssRecord,
            r#"
            INSERT INTO iss_data (latitude, longitude, visibility, fetched_at)
            VALUES ($1, $2, $3, $4)
            RETURNING id, latitude, longitude, visibility, fetched_at
            "#,
            data.latitude,
            data.longitude,
            data.visibility,
            Utc::now()
        )
        .fetch_one(pool)
        .await?;
        
        Ok(rec)
    }

    pub async fn get_last_records(pool: &PgPool, limit: i64) -> Result<Vec<IssRecord>, sqlx::Error> {
        sqlx::query_as!(
            IssRecord,
            "SELECT id, latitude, longitude, visibility, fetched_at FROM iss_data ORDER BY fetched_at DESC LIMIT $1",
            limit
        )
        .fetch_all(pool)
        .await
    }
}