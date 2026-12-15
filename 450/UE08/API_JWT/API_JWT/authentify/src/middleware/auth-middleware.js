// Middleware flexible avec des options
// Appel avec function(options)

const StatusCode = require('../core/statuscode');
const AuthJWT = require('../core/authjwt');

module.exports = function (options) {
    return function (req, res, next) {
        try {
            const token = req.header('Authorization').split(' ')[1];
            if (!token) return res.status(StatusCode.StatusSucessfulResponse.OK).json({ 'status': "access denied" });
            let decoded = AuthJWT.validateJWT(token);
            if (decoded === false) {
                return res.status(StatusCode.StatusClientErrorResponse.Unauthorized).json({ 'status': "access denied" });
            }else {
                console.log(decoded.data.uniqid);
                // https://stackoverflow.com/questions/38332492/add-custom-headers-to-request
                req.headers['Uniqid-Added-Header'] = decoded.data.uniqid;
            }
        } catch (error) {
            return res.status(StatusCode.StatusClientErrorResponse.Unauthorized).json({ 'status': "access denied" });
        }
        next()
    }
}


