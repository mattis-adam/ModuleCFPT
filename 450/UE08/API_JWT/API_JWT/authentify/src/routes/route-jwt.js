const express = require('express')
const router = express.Router()

const {
  validateJWT,
} = require('../controllers/jwt-ctrl')

/**
 * @swagger
 * tags:
 *   name: JWT
 *   description: Validate a JWT
 * /jwt/validate:
 *   post:
 *     summary: Validate jwt
 *     tags: [JWT]
 *     requestBody:
 *       required: true
 *       content:
 *         application/json:
 *           schema:
 *            type: object
 *            properties:
 *              jwt:
 *                type: string
 *                description: JsonWebToken for connexion
 *            example:
 *              jwt: eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiaWF0IjoxNTE2MjM5MDIyfQ.SflKxwRJSMeKKF2QT4fwpMeJf36POk6yJV_adQssw5c
 *     responses:
 *       200:
 *         description: The jwt is valid (expiration date also)
 *         content:
 *           application/json:
 *             schema:
 *               $ref: '#/components/schemas/JWTValidationResponse'
 *       401:
 *         description: JWT is not valid
 */

router.route('/validate').post(validateJWT)

module.exports = router
