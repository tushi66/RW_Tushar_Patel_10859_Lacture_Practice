
import { User } from "../models/User.js";
import bcrypt from "bcrypt";
import asyncHandler from "../utils/asyncHandler.js";

// GET MY PROFILE
// Logged-in user can see their profile

export const getMyProfile = asyncHandler(async (req, res) => {

    const user = await User.findById(req.user._id)
        .select("-password");

    if (!user) {
        return res.status(404).json({
            success: false,
            message: "User not found."
        });
    }

    res.status(200).json({
        success: true,
        user
    });
});


// UPDATE MY PROFILE
// Logged-in user can update name and email

export const updateMyProfile = asyncHandler(async (req, res) => {

    const { name, email } = req.body;

    const user = await User.findById(req.user._id);

    if (!user) {
        return res.status(404).json({
            success: false,
            message: "User not found."
        });
    }

    if (name !== undefined) user.name = name;
    
    if (email !== undefined) {
        const existingEmail = await User.findOne({
            email: email.trim().toLowerCase(),
            _id: { $ne: user._id }
        });

        if (existingEmail) {
            return res.status(409).json({
                success: false,
                message: "Email already registered."
            });
        }

        user.email = email.trim().toLowerCase();
    }

    await user.save();

    res.status(200).json({
        success: true,
        message: "Profile updated successfully.",
        user: {
            id: user._id,
            name: user.name,
            email: user.email,
            role: user.role
        }
    });
});


// CHANGE PASSWORD
// Logged-in user can change their password

export const changePassword = asyncHandler(async (req, res) => {

    const { currentPassword, newPassword } = req.body;

    if (!currentPassword || !newPassword) {
        return res.status(400).json({
            success: false,
            message: "Current and new passwords are required."
        });
    }

    if (newPassword.length < 6) {
        return res.status(400).json({
            success: false,
            message: "New password must contain at least 6 characters."
        });
    }

    const user = await User.findById(req.user._id);

    if (!user) {
        return res.status(404).json({
            success: false,
            message: "User not found."
        });
    }

    const isMatch = await bcrypt.compare(
        currentPassword,
        user.password
    );

    if (!isMatch) {
        return res.status(401).json({
            success: false,
            message: "Current password is incorrect."
        });
    }

    user.password = await bcrypt.hash(newPassword, 10);

    await user.save();

    res.status(200).json({
        success: true,
        message: "Password changed successfully."
    });
});


// GET ALL USERS
// Admin only

export const getAllUsers = asyncHandler(async (req, res) => {

    const users = await User.find()
        .select("-password")
        .sort({ createdAt: -1 });

    res.status(200).json({
        success: true,
        count: users.length,
        users
    });
});


// DELETE USER
// Admin only

export const deleteUser = asyncHandler(async (req, res) => {

    const user = await User.findById(req.params.id);

    if (!user) {
        return res.status(404).json({
            success: false,
            message: "User not found."
        });
    }

    if (user._id.toString() === req.user._id.toString()) {
        return res.status(400).json({
            success: false,
            message: "You cannot delete your own admin account."
        });
    }

    await User.findByIdAndDelete(req.params.id);

    res.status(200).json({
        success: true,
        message: "User deleted successfully."
    });
});
