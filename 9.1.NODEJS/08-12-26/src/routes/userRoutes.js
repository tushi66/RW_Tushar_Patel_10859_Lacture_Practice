
import express from "express";

import {
    getMyProfile,
    updateMyProfile,
    changePassword,
    getAllUsers,
    deleteUser
} from "../controllers/userController.js";

import authMiddleware from "../middleware/authMiddleware.js";
import adminMiddleware from "../middleware/adminMiddleware.js";

const router = express.Router();

// Logged-in user routes
router.get("/profile", authMiddleware, getMyProfile);
router.put("/profile", authMiddleware, updateMyProfile);
router.put("/change-password", authMiddleware, changePassword);

// Admin-only routes
router.get("/", authMiddleware, adminMiddleware, getAllUsers);
router.delete("/:id", authMiddleware, adminMiddleware, deleteUser);

export default router;
