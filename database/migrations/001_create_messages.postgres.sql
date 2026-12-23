-- PostgreSQL schema for Lumi Mini conversation history.
-- The runtime adapter currently applies this schema idempotently at startup.
-- Keep this file in sync with php/Memory/PostgresConversationStore.php.

CREATE TABLE IF NOT EXISTS messages (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    user_id VARCHAR(64) NOT NULL,
    conversation_id VARCHAR(64) NOT NULL,
    role VARCHAR(16) NOT NULL CHECK (role IN ('user', 'assistant')),
    content TEXT NOT NULL,
    created_at TIMESTAMPTZ NOT NULL
);

CREATE INDEX IF NOT EXISTS idx_messages_user_conversation_id
    ON messages (user_id, conversation_id, id);
