const Comment = require('../models/comment');
const Tools = require('../core/tools');
const StatusCode = require('../core/statuscode');


const getComments = async (req, res) => {
  const comments = await Comment.find();
  res.status(StatusCode.StatusSucessfulResponse.OK).json(
    comments.map((t) => {
      return { uniqid: t.uniqid, useruniqid: t.useruniqid, title: t.title };
    })
  );
}

const insertComment = async (req, res) => {
  let body = req.body;
  let title = body.title;
  const uniqid = Tools.uniqidGenerator("comment_", true);

  const useruniqid = req.headers['Uniqid-Added-Header'];

  const newComment = new Comment({
    "uniqid": uniqid,
    "useruniqid": useruniqid,
    "title": title
  });
  newComment.save().then(() => {
    res.status(StatusCode.StatusSucessfulResponse.Created).json(
      {
        "uniqid": uniqid,
        'status': "comment created"
      }
    );
  }).catch(() => {
    res.status(StatusCode.StatusClientErrorResponse.BadRequest).json({ 'status': "comment was not inserted" })
  });
};

const getCommentByUniqid = async (req, res) => {
  let params = req.params;
  const comment = await Comment.findOne({ uniqid: params.uniqid });
  if (comment != undefined) {
    res.status(StatusCode.StatusSucessfulResponse.OK).json(
      {
        "title": comment.title,
        "useruniqid": comment.useruniqid
      }
    );
  } else {
    res.status(StatusCode.StatusSucessfulResponse.NoContent).json()
  }
}

const updateComment = async (req, res) => {
  let params = req.params;
  let body = req.body;
  const useruniqid = req.headers['Uniqid-Added-Header'];
  console.log(useruniqid + "update")
  const comment = await Comment.findOne({ uniqid: params.uniqid }).updateOne(body);
  console.log(comment);
  if (comment != undefined && comment.useruniqid == useruniqid) {
    res.status(StatusCode.StatusSucessfulResponse.OK).json(
      {
        "status": "comment updated"
      }
    );
  } else if (comment.useruniqid != useruniqid) {
    res.status(StatusCode.StatusClientErrorResponse.Forbidden).json()
  } else {
    res.status(StatusCode.StatusSucessfulResponse.NoContent).json()
  }
}

const deleteComment = async (req, res) => {

  let params = req.params;

  const useruniqid = req.headers['Uniqid-Added-Header'];

  try {
    const comment = await Comment.findOneAndDelete({ uniqid: params.uniqid });
    console.log(comment);
    if (comment != null && comment.useruniqid == useruniqid) {
      res.status(StatusCode.StatusSucessfulResponse.OK).json(
        {
          "status": "comment deleted"
        }
      );
    } else if (comment.useruniqid != useruniqid) {
      res.status(StatusCode.StatusClientErrorResponse.Forbidden).json();
    } else {
      res.status(StatusCode.StatusSucessfulResponse.NoContent).json();
    }
  }
  catch (e) {
    res.status(StatusCode.StatusSucessfulResponse.NoContent).json();
  }
}


module.exports = { getComments, getCommentByUniqid, insertComment, deleteComment, updateComment }; 