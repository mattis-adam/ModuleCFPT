const express = require('express')
const router = express.Router()

const {
  insertComment,
  getComments,
  getCommentByUniqid,
  deleteComment, 
  updateComment
} = require('../controllers/comment-ctrl')

const authmw = require('../middleware/auth-middleware')

/**
 * @swagger
 * tags:
 *   name: Comment
 *   description: API for Comment (authentification required)
 */

/**
 * @swagger
 * /comment:
 *   post:
 *     summary: Création d'un commentaire protégé
 *     security:
 *       - bearerAuth: []
 *     tags: [Comment]
 *     requestBody:
 *       required: true
 *       content:
 *         application/json:
 *           schema:
 *             $ref: '#/components/schemas/Comment'
 *     responses:
 *       201:
 *         description: OK
 *         content:
 *           application/json:
 *             schema:
 *              type: object
 *              properties:
 *                uniqid:
 *                  type: string
 *                  description: UniqId for the comment created
 *                status:
 *                  type: string
 *                  description: UniqId for the comment created
 *              example:
 *                uniqid: comment_68469fca58e19757.5696562
 *                status: "comment created"
 *       401:
 *         description: Non autorisé
 */

router.post('/',authmw());
router.route('/').post(insertComment)

/**
 * @swagger
 * /comment:
 *   get:
 *     summary: Retourne une liste de commentaires
 *     tags: [Comment]
 *     responses:
 *       200:
 *         description: Réponse OK
 *         content:
 *           application/json:
 *             schema:
 *               type: array
 *               items:
 *                 allOf:
 *                   - $ref: '#/components/schemas/Comment'
 *                   - type: object
 *                     properties:
 *                       uniqid:
 *                         type: string
 *                 example: 
 *                  uniqid: comment_68469fca58e19757.56965630
 *                  title: comment title
 *                  useruniqid: user_68469fca58e19757.56965630
*/
router.route('/').get(getComments)

/**
 * @swagger
 * /comment/{uniqid}:
 *   patch:
 *     summary: Update avec Accès protégé
 *     security:
 *       - bearerAuth: []
 *     tags: [Comment]
 *     parameters:
 *       - in: path
 *         name: uniqid
 *         required: true
 *         schema:
 *           type: string
 *         description: ID de l’élément
 *     requestBody:
 *       content:
 *         application/json:
 *           schema:
 *             $ref: '#/components/schemas/Comment'
 *     responses:
 *       200:
 *         description: OK
 *         content:
 *           application/json:
 *             schema:
 *              type: object
 *              properties:
 *                status:
 *                  type: string
 *                  description: etat du changement de commentaire
 *              example:
 *                status: "comment updated"
 *       401:
 *         description: Non autorisé
 *       403:
 *         description: Seul le user peut modifier son commentaire
 */

/**
 * @swagger
 * /comment/{uniqid}:
 *   delete:
 *     summary: Delete avec Accès protégé
 *     security:
 *       - bearerAuth: []
 *     tags: [Comment]
 *     parameters:
 *       - in: path
 *         name: uniqid
 *         required: true
 *         schema:
 *           type: string
 *         description: ID de l’élément
 *     responses:
 *       200:
 *         description: OK
 *         content:
 *           application/json:
 *             schema:
 *              type: object
 *              properties:
 *                status:
 *                  type: string
 *                  description: etat d'effacement du commentaire
 *              example:
 *                status: "comment delete"
 *       401:
 *         description: Non autorisé
 *       403:
 *         description: Seul le user peut effacer son commentaire
 */

/**
 * @swagger
 * /comment/{uniqid}:
 *   get:
 *     summary: Get one comment
 *     tags: [Comment]
 *     parameters:
 *       - in: path
 *         name: uniqid
 *         required: true
 *         schema:
 *           type: string
 *         description: ID de l’élément
 *     responses:
 *       200:
 *         description: If comment exists
 *         content:
 *          application/json:
 *           schema:
 *             $ref: '#/components/schemas/Comment'
 *       204:
 *         description: Non comment found   
 */

router.delete('/:uniqid', authmw())
router.patch('/:uniqid', authmw())
router.route('/:uniqid').get(getCommentByUniqid).delete(deleteComment).patch(updateComment);

module.exports = router
