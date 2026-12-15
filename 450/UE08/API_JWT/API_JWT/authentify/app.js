const express = require('express');
const app = express();

// Swagger
const swaggerUi = require('swagger-ui-express');
// const swaggerDocument = require('./swagger.json');
const swaggerJsdoc = require('swagger-jsdoc');

const optionsSwaggerJSDoc = {
  failOnErrors: true, // Whether or not to throw when parsing errors. Defaults to false.
  definition: {
    openapi: '3.0.0',
    info: {
      title: 'API test 2',
      version: '1.0.0',
    },
  },
  apis: ['./src/routes/route-*.js'],
};

const swaggerSpec = swaggerJsdoc(optionsSwaggerJSDoc);

const optionsSwaggerUI = {
//   explorer: true
};

app.use('/api-docs', swaggerUi.serve, swaggerUi.setup(swaggerSpec, optionsSwaggerUI));

// Middleware
app.use(express.urlencoded({ extended: false }))
app.use(express.json())

const connectDB = require('./src/db/connect');
const userRouter = require('./src/routes/route-user');
const jwtRouter = require('./src/routes/route-jwt');
const bookRouter = require('./src/routes/route-book');
const commentRouter = require('./src/routes/route-comment');

app.use('/user', userRouter);
app.use('/jwt', jwtRouter);
app.use('/book', bookRouter);
app.use('/comment', commentRouter);

const PORT = 80;
const start = async () => {
    try {
        
        let MONGO_URI = `mongodb://${process.env.MONGO_INITDB_ROOT_USERNAME}:${process.env.MONGO_INITDB_ROOT_PASSWORD}@mongo:27017/${process.env.MONGO_INITDB_DATABASE}?authSource=admin`;
        console.log(MONGO_URI)
        await connectDB(MONGO_URI);
    } catch (error) {
        console.log(error);
    }
};

app.listen(PORT, () => console.log(`Server is listening port ${PORT}...`));

start();