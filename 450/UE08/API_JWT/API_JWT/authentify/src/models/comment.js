const mongoose = require('mongoose')

const commentSchema = new mongoose.Schema(
    {
        uniqid: {
            type: "string",
            required: [true, 'uniqid must be provided'],
            unique: true
        },
        useruniqid: {
            type: "string",
            required: [true, 'uniqid must be provided'],
        },
        title: {
            type: "string",
            required: ["true", "comment title must be provided"],
            unique:  false
        }
    }
);

module.exports = mongoose.model('Comment', commentSchema)
