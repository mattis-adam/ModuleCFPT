const Book = require('../models/book');
const Tools = require('../core/tools');
const StatusCode = require('../core/statuscode');

const getBooks = async (req, res) => {
  const books = await Book.find();
  res.status(StatusCode.StatusSucessfulResponse.OK).json(
    books.map((t) => {
        return {uniqid:t.uniqid,title:t.title,author:t.author,publication:t.publication};
      })
  );
}

const insertBook = async (req, res) => {
  let body = req.body;
  let title = body.title;
  let author = body.author;
  let publication = body.publication;

  const uniqid = Tools.uniqidGenerator("book_", true);

  const newBook = new Book({
    "uniqid": uniqid,
    "title": title,
    "author": author,
    "publication": publication
  });

  newBook.save().then(() => {
    res.status(StatusCode.StatusSucessfulResponse.Created).json(
      {
        "uniqid": uniqid,
        'status': "book created"
      }
    );
  }).catch(() => {
    res.status(StatusCode.StatusClientErrorResponse.BadRequest).json({ 'status': "book was not inserted" })
  });
};

const getBookByUniqid = async (req, res) => {
  let params = req.params;
  const book = await Book.findOne({ uniqid: params.uniqid });
  if (book != undefined) {
    res.status(StatusCode.StatusSucessfulResponse.OK).json(
      {
        "title": book.title,
        "author": book.author,
        'publication': book.publication
      }
    );
  } else {
    res.status(StatusCode.StatusSucessfulResponse.NoContent).json()
  }
}

const updateBook = async (req, res) => {
  let params = req.params;
  let body = req.body;

  const book = await Book.findOne({ uniqid: params.uniqid }).updateOne(body);
  if (book != undefined) {
    res.status(StatusCode.StatusSucessfulResponse.OK).json(
      {
        "title": book.title,
        "author": book.author,
        'publication': book.publication
      }
    );
  } else {
    res.status(StatusCode.StatusSucessfulResponse.NoContent)
  }
}

const deleteBook = async (req, res) => {

  let params = req.params;
  try {
    const book = await Book.findOneAndDelete({ uniqid: params.uniqid });
    console.log(book);
    if (book != null) {
      res.status(StatusCode.StatusSucessfulResponse.OK).json(
          {
            "status": "book deleted"
          }
        );
    } else {
      res.status(StatusCode.StatusSucessfulResponse.NoContent).json();
    }
  }
  catch(e) {
    res.status(StatusCode.StatusSucessfulResponse.NoContent).json();
  }
}


module.exports = { getBooks, getBookByUniqid, insertBook, deleteBook, updateBook}; 