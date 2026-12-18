CREATE TABLE users (
    id              SERIAL PRIMARY KEY,
    username        VARCHAR(32)  NOT NULL,
    email           VARCHAR(255) NOT NULL,
    password_hash   VARCHAR(255) NOT NULL,
    is_verified     BOOLEAN      NOT NULL DEFAULT FALSE,
    notify_comments BOOLEAN      NOT NULL DEFAULT TRUE,
    created_at      TIMESTAMP    NOT NULL DEFAULT NOW()
);

CREATE UNIQUE INDEX users_username_unique ON users (LOWER(username));
CREATE UNIQUE INDEX users_email_unique    ON users (LOWER(email));

CREATE TABLE tokens (
    id          SERIAL PRIMARY KEY,
    user_id     INTEGER     NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    type        VARCHAR(10) NOT NULL CHECK (type IN ('verify', 'reset')),
    token_hash  CHAR(64)    NOT NULL UNIQUE,
    expires_at  TIMESTAMP   NOT NULL
);

CREATE TABLE images (
    id          SERIAL PRIMARY KEY,
    user_id     INTEGER     NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    filename    VARCHAR(64) NOT NULL UNIQUE,
    created_at  TIMESTAMP   NOT NULL DEFAULT NOW()
);

CREATE TABLE likes (
    user_id     INTEGER NOT NULL REFERENCES users(id)  ON DELETE CASCADE,
    image_id    INTEGER NOT NULL REFERENCES images(id) ON DELETE CASCADE,
    PRIMARY KEY (user_id, image_id)
);

CREATE TABLE comments (
    id          SERIAL PRIMARY KEY,
    image_id    INTEGER   NOT NULL REFERENCES images(id) ON DELETE CASCADE,
    user_id     INTEGER   NOT NULL REFERENCES users(id)  ON DELETE CASCADE,
    body        TEXT      NOT NULL CHECK (LENGTH(body) BETWEEN 1 AND 1000),
    created_at  TIMESTAMP NOT NULL DEFAULT NOW()
);
