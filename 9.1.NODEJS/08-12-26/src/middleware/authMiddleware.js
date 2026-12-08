
import jwt from "jsonwebtoken";
import { User } from "../models/User.js";
import asyncHandler from "../utils/asyncHandler.js";

const authMiddleware = asyncHandler(async (req, res, next) => {

    const authHeader = req.headers.authorization;

    if (!authHeader || !authHeader.startsWith("Bearer ")) {
        return res.status(401).json({
            success: false,
            message: "Access denied. Please login."
        });
    }

    const token = authHeader.split(" ")[1];

    const decoded = jwt.verify(
        token,
        process.env.JWT_ACCESS_TOKEN
    );

    if (decoded.type !== "access") {
        return res.status(401).json({
            success: false,
            message: "Invalid access token."
        });
    }

    const user = await User.findById(decoded.sub).select("-password");

    if (!user) {
        return res.status(401).json({
            success: false,
            message: "User not found."
        });
    }

    req.user = user;

    next();
});

export default authMiddleware;
