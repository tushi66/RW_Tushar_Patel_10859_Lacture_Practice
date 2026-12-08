
export const notFound = (req, res, next) => {
    res.status(404);

    next(new Error(
        `Route not found: ${req.method} ${req.originalUrl}`
    ));
};

export const errorHandler = (err, req, res, next) => {

    let status = res.statusCode === 200 ? 500 : res.statusCode;

    let message = err.message || "Server error";

    // MongoDB duplicate key error
    if (err.code === 11000) {
        status = 409;
        message = "Email already registered.";
    }

    // Invalid MongoDB ObjectId
    else if (err.name === "CastError") {
        status = 400;
        message = "Invalid resource ID.";
    }

    // MongoDB validation error
    else if (err.name === "ValidationError") {
        status = 400;
        message = err.message;
    }

    // JWT errors
    else if (err.name === "JsonWebTokenError") {
        status = 401;
        message = "Invalid token.";
    }

    else if (err.name === "TokenExpiredError") {
        status = 401;
        message = "Token expired. Please login again.";
    }

    res.status(status).json({
        success: false,
        message
    });
};
