const express = require('express')
const router = express.Router()

const {
  registerUser,
  loginUser
} = require('../controllers/user-ctrl')

/**
 * @swagger
 * tags:
 *   name: User
 *   description: API for User
 * /user/register:
 *   post:
 *     summary: Create a new user
 *     tags: [User]
 *     requestBody:
 *       required: true
 *       content:
 *         application/json:
 *           schema:
 *             $ref: '#/components/schemas/User'
 *     responses:
 *       201:
 *         description: The registration is successfull.
 *         content:
 *           application/json:
 *             schema:
 *               $ref: '#/components/schemas/RegisterResponse'
 *       400:
 *         description: Registration was not successfull
 */
router.route('/register').post(registerUser)

/**
 * @swagger
 * tags:
 *   name: User
 *   description: API for User
 * /user/login:
 *   post:
 *     summary: Login a user
 *     tags: [User]
 *     requestBody:
 *       required: true
 *       content:
 *         application/json:
 *           schema:
 *             $ref: '#/components/schemas/Login'
 *     responses:
 *       200:
 *         description: The login was successfull.
 *         content:
 *           application/json:
 *             schema:
 *               $ref: '#/components/schemas/LoginResponse'
 *       401:
 *         description: login was not successful
 */
router.route('/login').post(loginUser)

module.exports = router
