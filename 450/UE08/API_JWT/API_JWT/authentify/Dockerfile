FROM node:22-slim

WORKDIR /usr/src/app

COPY . .

RUN npm install

EXPOSE 80

CMD ["node", "app.js"]