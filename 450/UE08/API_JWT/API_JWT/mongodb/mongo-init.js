try {
   print("CREATING USER")
   db.createCollection("users", {
      validator: {
         $jsonSchema: {
            bsonType: "object",
            required: ["uniqid", "username", "password_hash", "created_at"],
            properties: {
               _id: {
                  bsonType: "objectId"
               },
               uniqid: {
                  bsonType: "string",
                  description: "doit être une chaîne de caractères unique"
               },
               username: {
                  bsonType: "string",
                  description: "doit être une chaîne de caractères unique et est requis"
               },
               password_hash: {
                  bsonType: "string",
                  description: "doit être une chaîne de caractères et est requis"
               },
               created_at: {
                  bsonType: "string",
                  description: "doit être une date et est requis"
               }
            }
         }
      }
   });

   db.users.createIndex({ uniqid: 1 }, { unique: true });
   db.users.createIndex({ username: 1 }, { unique: true });

   print("CREATING BOOKS")
   db.createCollection("books", {
      validator: {
         $jsonSchema: {
            bsonType: "object",
            required: ["uniqid", "title", "author", "publication"],
            properties: {
               _id: {
                  bsonType: "objectId"
               },
               uniqid: {
                  bsonType: "string",
                  description: "doit être une chaîne de caractères unique"
               },
               title: {
                  bsonType: "string",
                  description: "doit être une chaîne de caractères unique et est requis"
               },
               author: {
                  bsonType: "string",
                  description: "doit être une chaîne de caractères et est requis"
               },
               publication: {
                  bsonType: "string",
                  description: "doit être une date et est requis"
               }
            }
         }
      }
   });

   db.books.createIndex({ uniqid: 1 }, { unique: true });
   db.books.createIndex({ title: 1 }, { unique: true });

   db.createCollection("comments", {
      validator: {
         $jsonSchema: {
            bsonType: "object",
            required: ["uniqid","useruniqid","title"],
            properties: {
               _id: {
                  bsonType: "objectId"
               },
               uniqid: {
                  bsonType: "string",
                  description: "doit être une chaîne de caractères unique"
               },
               useruniqid: {
                  bsonType: "string",
                  description: "Le uniqid de l'utilisateur qui a fait le commentaire"
               },
               title: {
                  bsonType: "string",
                  description: "Un titre non unique"
               }
            }
         }
      }
   });

   db.comments.createIndex({ uniqid: 1 }, { unique: true });
} catch (error) {
   print(`Failed to create developer db user:\n${error}`);
}