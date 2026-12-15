const mongoose = require('mongoose')

const bookSchema = new mongoose.Schema(
    {
        uniqid: {
            type: "string",
            required: [true, 'uniqid must be provided'],
            unique: true
        },
        title: {
            type: "string",
            required: [true, 'title must be provided'],
            unique: true
        },        
        author: {
            type: "string",
            required: [true, 'author must be provided'],
        },
        publication: {
            type: "string",
            required: [true, 'date must be provided']
        }

    }
);

module.exports = mongoose.model('Book', bookSchema)
