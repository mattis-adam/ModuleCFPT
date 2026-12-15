const express = require('express')
const router = express.Router()

const {
  insertBook,
  getBooks,
  getBookByUniqid,
  deleteBook, 
  updateBook
} = require('../controllers/book-ctrl')

/**
 * @swagger
 * tags:
 *   name: Book
 *   description: API for Book (no authentification required)
 * /book:
 *   post:
 *     summary: Create a new book
 *     tags: [Book]
 *     requestBody:
 *       required: true
 *       content:
 *         application/json:
 *           schema:
 *             $ref: '#/components/schemas/Book'
 *     responses:
 *       201:
 *         description: The book was created.
 *         content:
 *           application/json:
 *             schema:
 *              type: object
 *              properties:
 *                uniqid:
 *                  type: string
 *                  description: UniqId for the book created
 *              example:
 *                uniqid: book_68469fca58e19757.5696562
 *       400:
 *         description: Book was not created
 *   get:
 *     summary: Get all books
 *     tags: [Book]
 *     responses:
 *       200:
 *         description: list of all books
 *         content:
 *           application/json:
 *             schema:
 *              type: array
 *              items:
 *                type: object
 *                properties:
 *                  uniqid:
 *                    type: string
 *                    description: Uniqid for the book
 *                  title:
 *                    type: string
 *                    description: title of book
 *                  author:
 *                    type: string
 *                    description: author of book
 *                  publication:
 *                    type: string
 *                    description: year of publication
 */
router.route('/').post(insertBook);
router.route('/').get(getBooks)

/**
 * @swagger
 * /book/{uniqid}:
 *   get:
 *     summary: Get one bo0ok
 *     tags: [Book]
 *     parameters:
 *       - in: path
 *         name: uniqid
 *         required: true
 *         schema:
 *           type: string
 *         description: ID de l’élément
 *     responses:
 *       200:
 *         description: If book exists
 *         content:
 *          application/json:
 *           schema:
 *             $ref: '#/components/schemas/Book'
 *       204:
 *         description: No book found    
 *   delete:
 *     summary: Delete one bo0ok
 *     tags: [Book]
 *     parameters:
 *       - in: path
 *         name: uniqid
 *         required: true
 *         schema:
 *           type: string
 *         description: ID de l’élément
 *     responses:
 *       200:
 *         description: Book was deleted
 *         content:
 *           application/json:
 *             schema:
 *              type: object
 *              properties:
 *                status:
 *                  type: string
 *                  description: book deleted
 *              example:
 *                status: "book deleted"
 *       204:
 *         description: "No book found"
 *   patch:
 *     summary: Update one bo0ok
 *     tags: [Book]
 *     parameters:
 *       - in: path
 *         name: uniqid
 *         required: true
 *         schema:
 *           type: string
 *         description: ID de l’élément
 *     requestBody:
 *       required: true
 *       content:
 *         application/json:
 *           schema:
 *             $ref: '#/components/schemas/Book'
 *     responses:
 *       200:
 *         description: Book was updated
 *         content:
 *          application/json:
 *           schema:
 *             $ref: '#/components/schemas/Book'
 *       204:
 *         description: "No book found"
 */
router.route('/:uniqid').get(getBookByUniqid).delete(deleteBook).patch(updateBook);

module.exports = router
