const { Pool } = require('pg');

const initDb = async () => {
  let pool;
  try {
    pool = new Pool({
      connectionString: process.env.NEON_DATABASE_URL,
    });
    await pool.query(`
      CREATE TABLE IF NOT EXISTS event_registrations (
        id SERIAL PRIMARY KEY,
        created_at TIMESTAMPTZ NOT NULL,
        name TEXT NOT NULL,
        email TEXT NOT NULL,
        team TEXT NOT NULL,
        captain TEXT NOT NULL,
        instagram TEXT NOT NULL,
        event TEXT NOT NULL,
        event_date TEXT NULL,
        fee TEXT NULL,
        captain_photo BYTEA NULL,
        payment_screenshot BYTEA NULL
      );
    `);
    console.log('Database initialized successfully.');
    await pool.end();
  } catch (error) {
    console.error('Failed to initialize the database:', error);
    process.exit(1);
  }
};

initDb();