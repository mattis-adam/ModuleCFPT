
/**
 * @swagger
 * components:
 *   schemas:
 *     User:
 *       type: object
 *       required:
 *         - username
 *         - password
 *       properties:
 *         username:
 *           type: string
 *           description: Short username used for logging
 *         password:
 *           type: string
 *           description: User password
 *       example:
 *         username: "bob74"
 *         password: "12345678"
 */

/**
 * @swagger
 * components:
 *   schemas:
 *     Book:
 *       type: object
 *       required:
 *         - title
 *         - author
 *         - publication
 *       properties:
 *         title:
 *           type: string
 *           description: Title of book
 *         author:
 *           type: string
 *           description: Author of book
 *         publication:
 *           type: string
 *           description: Year of publication
 *       example:
 *         title: "L'Appel de Cthulhu"
 *         author: "H. P. Lovecraft"
 *         publication: "1928"
 */

/**
 * @swagger
 * components:
 *   schemas:
 *     RegisterResponse:
 *       description: Response after successfull registration
 *       type: object
 *       properties:
 *         uniqid:
 *           type: string
 *           description: The auto-generated uniqid of the user
 *         status:
 *           type: string
 *           description: status of registration (successfull or not)
 *       example:
 *         uniqid: "user_4322-432ede-343-f434"
 *         status: "user created"
 */

/**
 * @swagger
 * components:
 *   schemas:
 *     Login:
 *       description: login
 *       type: object
 *       properties:
 *         username:
 *           type: string
 *           description: Username of user
 *         password:
 *           type: string
 *           description: Password
 *       example:
 *         username: "bob74"
 *         password: "12345678"
 */

/**
 * @swagger
 * components:
 *   schemas:
 *     LoginResponse:
 *       description: Response after successfull login
 *       type: object
 *       properties:
 *         jwt:
 *           type: string
 *           description: JsonWebToken for connexion
 *         uniqid:
 *           type: string
 *           description: The auto-generated uniqid of the user
 *         username:
 *           type: string
 *           description: Username of user
 *         status:
 *           type: string
 *           description: status of login (successfull or not)
 *       example:
 *         jwt: eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiaWF0IjoxNTE2MjM5MDIyfQ.SflKxwRJSMeKKF2QT4fwpMeJf36POk6yJV_adQssw5c
 *         uniqid: "user_4322-432ede-343-f434"
 *         username: "bob74"
 *         status: "login successful"
 */

/**
* @swagger
* components:
*  schemas:
*    JWTValidationResponse:
*      type: object
*      properties:
*        user:
*          type: object
*          properties:
*            uniqid:
*              type: string
*              example: user_68469fca58e19757.56965628
*            username:
*              type: string
*              example: user874
*            fullname:
*              type: string
*              example: C.Z.
*        status:
*          type: string
*          example: "jwt validate"
*/

/**
 * @swagger
 * components:
 *   schemas:
 *     Comment:
 *       type: object
 *       properties:
 *         title:
 *           type: string
 *           description: Titre du commentaire
 *         useruniqid:
 *           type: string
 *           description: Identifiant unique de l'utilisateur
 *       required:
 *         - title
 *         - useruniqid
 */

/**
 * @swagger
 * components:
 *   securitySchemes:
 *     bearerAuth:
 *       type: http
 *       scheme: bearer
 *       bearerFormat: JWT
 */