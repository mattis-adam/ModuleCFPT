const User = require('../models/user');
const Tools = require('../core/tools');
const StatusCode = require('../core/statuscode');
const AuthJWT = require('../core/authjwt');
const bcrypt = require('bcryptjs');

const registerUser = async (req, res) => {
  let body = req.body;
  let username = body.username;
  let password = body.password;
  let date = new Date();
  let createdAt = `${date.getFullYear()}-${(date.getMonth() + 1).toString().padStart(2, '0')}-${date.getDate().toString().padStart(2, '0')} ${date.getHours().toString().padStart(2, '0')}:${date.getMinutes().toString().padStart(2, '0')}:${date.getSeconds().toString().padStart(2, '0')}`;

  const saltRounds = 10; // Le nombre de rounds pour le sel (plus c'est élevé, plus c'est sécurisé mais lent)

  bcrypt.hash(password, saltRounds, function (err, password_hash) {
    if (err) {
      res.status(StatusCode.StatusClientErrorResponse.BadRequest).json({ 'status': "registration was not successful (hash)" })
    } else {
      const uniqid = Tools.uniqidGenerator("user_", true);
      const newUser = new User({
        "uniqid": uniqid,
        "username": username,
        "password_hash": password_hash,
        "created_at": createdAt
      });

      newUser.save().then(() => {
        res.status(StatusCode.StatusSucessfulResponse.Created).json(
          {
            "uniqid": uniqid,
            'status': "user created"
          }
        );
      }).catch(() => {
        res.status(StatusCode.StatusClientErrorResponse.BadRequest).json({ 'status': "registration was not successful (database)" })
      });
    }
  });


};


const loginUser = async (req, res) => {
  let body = req.body;

  let username = body.username;
  let password = body.password;

  const user = await User.findOne({ username: username });

  if (user != undefined) {
    bcrypt.compare(password, user.password_hash, function (err, result) {
      if (err) {
        console.error(err);
      } else if (result) {
        res.status(StatusCode.StatusSucessfulResponse.OK).json(
          {
            "jwt": AuthJWT.generateJWT(user.uniqid, user.username, user.fullname),
            "uniqid": user.uniqid,
            'username': user.username,
            'status': "login successful"
          }
        );
      } else {
        res.status(StatusCode.StatusClientErrorResponse.Forbidden).json({ 'status': "login was not successful" })
      }
    });
  } else {
    res.status(StatusCode.StatusClientErrorResponse.Forbidden).json({ 'status': "login was not successful" })
  }
}

module.exports = { registerUser, loginUser };