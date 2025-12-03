const mysql = require('mysql2');

function createConnection() {
    return mysql.createConnection({
        host: 'localhost',
        user: 'root',
        password: 'macbook',
        database: 'blog'
    });
}

function init(callback) {
    const connection = createConnection();
    connection.query('SELECT * FROM posts', (error, results) => {
        connection.end();
        if (error) {
            callback(error, null);
        } else {
            callback(null, results);
        }
    });
}

function addNewPost(title, text, callback) {
    const connection = createConnection();
    connection.query(
        'INSERT INTO posts (title, text) VALUES (?, ?)',
        [title, text],
        (error, results) => {
            connection.end();
            if (error) {
                callback(error, null);
            } else {
                callback(null, results);
            }
        }
    );
}

module.exports = {
    init,
    addNewPost
};
