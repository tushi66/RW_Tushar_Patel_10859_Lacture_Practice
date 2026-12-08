
import mongoose from "mongoose";

const userSchema = new mongoose.Schema({

    name: {
        type: String,
        required: true,
        lowercase: true,
        trim: true
    },

    email: {
        type: String,
        required: true,
        unique: true
    },

    password: {
        type: String,
        required: true,
        minLength: 6
    },

    role: {
        type: String,
        enum: ["user", "admin"],
        default: "user"
    },

    refreshTokenHash: {
        type: String,
        default: null,
        select: false
    },

    refreshTokenExpireAt: {
        type: Date,
        default: null,
        select: false
    }

}, { timestamps: true });

export const User = mongoose.model("User", userSchema);
