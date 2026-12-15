const jwt = require('jsonwebtoken');

let secretKey = 'insta de folie';

function generateJWT(uniqid, username, fullname) {
  let payload = {
    'iss': 'http://authentify',  // L'émetteur du token
    'iat': Math.floor(Date.now() / 1000) - 30,               // Heure de création
    'nbf': Math.floor(Date.now() / 1000) - 30,               // "Not before", pour contrôler la validité du token
    'exp': Math.floor(Date.now() / 1000) - 30 + 3600,        // Expiration du token (ici 1 heure)
    'data': {
      'uniqid': uniqid,
      'username': username
    }
  };

  return jwt.sign(payload, secretKey, { algorithm: 'HS256' });
}

function validateJWT(token) {
  try {
    decoded = jwt.verify(token, secretKey);
    return decoded;
  } catch (e) {
    console.log(e);
    return false;
  }
}

module.exports = { generateJWT, validateJWT };