import { User } from "../models/User.js";
import bcrypt from 'bcrypt'
import jwt from 'jsonwebtoken'

// register

// anyone can register 

const Register_User = async(req , res) => {
    try{
        const {name , email , password , role} = req.body;

        if(!name || !email || !password){
            return res.status(400).json({
                success:false,
                message:"Name , email and password are required."
            })
        }

        const existingUser = await User.findOne({email});

        if(existingUser){
            return res.status(400).json({
                success:true,
                message:"Email already registered. Please Login."
            })
        }

        const hashPassword = await bcrypt.hash(password , 10);

        const user = await User.create({
            name,
            email,
            password:hashPassword,
            role:role || "user"
        })

        res.status(201).json({
            success:true,
            message:"Registration successfull.",
            user:{
                id:user._id,
                name:user.name,
                email:user.email,
                role:user.role
            }
        })
    }catch(error){
        res.status(500).json({
            success:false,
            message:error.message
        })
    }
    
}



