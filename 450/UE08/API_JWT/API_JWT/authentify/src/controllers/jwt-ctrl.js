const AuthJWT = require('../core/authjwt');
const StatusCode = require('../core/statuscode');

const validateJWT = async (req, res) => {
  const token = req.header('Authorization').split(' ')[1];
  if (!token) return res.status(StatusCode.StatusClientErrorResponse.BadRequest).json({ 'status': "jwt invalidate" });
  let decoded = AuthJWT.validateJWT(token);
  if (decoded !== false) {
    return res.status(StatusCode.StatusSucessfulResponse.OK).json({ 'user': decoded['data'], 'status': "jwt validate" });
  } else {
    return res.status(StatusCode.StatusClientErrorResponse.BadRequest).json({ 'status': "jwt invalidate" });
  }
};


module.exports = { validateJWT };