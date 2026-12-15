const mongoose = require('mongoose')

const userSchema = new mongoose.Schema(
    {
        uniqid: {
            type: "string",
            required: [true, 'uniqid must be provided'],
            unique: true
        },
        username: {
            type: "string",
            required: [true, 'username must be provided'],
            unique: true
        },
        password_hash: {
            type: "string",
            required: [true, 'password_hash must be provided']
        },
        created_at: {
            type: "string",
            required: [true, 'createAt must be provided']
        }

    }
);

module.exports = mongoose.model('User', userSchema)
