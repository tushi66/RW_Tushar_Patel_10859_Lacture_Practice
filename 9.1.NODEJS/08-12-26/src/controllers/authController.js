import { User } from "../models/User.js";
import bcrypt from "bcrypt";
import generateToken from "../utils/generateToken.js";
import asyncHandler from "../utils/asyncHandler.js";
import crypto from 'crypto'
import jwt from 'jsonwebtoken'

// Constant

const ACCESS_TTL = process.env.ACCESS_TOKEN_TTL
const REFRESH_TTL = process.env.REFRESH_TOKEN_TTL

// Cookies

const cookieOptions = () => ({
  httpOnly:true,
  secure:process.env.NODE_ENV,
  sameSite:"strict",
  path:"/api/auth",
  maxAge:7 * 24 * 60 * 60 * 1000
})

const hashToken = (token) => {
  crypto.createHash("sha256").update(token).digest("hex")

}
const publicUser = (user) => ({
  id:user._id,
  name:user.name,
  email:user.email,
  role:user.role
})

const CreateAccessToken = (user) => jwt.sign(
  {
  sub:user._id.toString(),
  type:"access"
  },
  {
    expiresIn:ACCESS_TTL
  }
)

const CreateRefreshToken = (user) => jwt.sign(
  {
  sub:user._id.toString(),
  type:"refresh"
  },
  {
    expiresIn:REFRESH_TTL
  }
)

const Register_Session = async(user , res) => {
  const refreshToken = CreateRefreshToken(user)
  const decoded = jwt.decode(refreshToken)
  user.refreshTokenHash = hashToken(refreshToken)
  user.refreshTokenExpireAt = new Date(decoded.exp * 1000);
  await user.save()
  res.cookie("refreshToken" , refreshToken , cookieOptions())
  return CreateAccessToken(user);
}

// Register

// Anyone can Register

export const Register_User = asyncHandler(async (req, res) => {

  const { name, email, password, role } = req.body;

  if (!name || !email || !password) {
    return res.status(400).json({
      success: false,
      message: "Name , email and password are required.",
    });
  }

  const existingUser = await User.findOne({ email });

  if (existingUser) {
    return res.status(400).json({
      success: true,
      message: "Email already registered. Please Login.",
    });
  }

  const hashPassword = await bcrypt.hash(password, 10);

  const user = await User.create({
    name,
    email,
    password: hashPassword,
    role: role || "user",
  });

  res.status(201).json({
    success: true,
    message: "Registration successfull.",
    user: {
      id: user._id,
      name: user.name,
      email: user.email,
      role: user.role,
    },
  });
});


// Login API

export const login = asyncHandler(async(req , res) => {
  const {email , password} = req.body

  if(!email || !password) return res.status(400).json({success:false , message:"Email and Password are required."})

  const user = await User.findOne({email:email.trim().toLowercase()}).select("password  + refreshTokenhash + refreshTokenExpireAt")

  if(!user || !(await bcrypt.compare(password , user.password))){
    return res.status(401).json({
      success:false,
      message:"Invalid email or password."
    })
  }

  const accessToken = await Register_Session(user , res)

  return res.json({
    success:true,
    message:"Login Successfull",
    accessToken,
    user:publicUser(user)
  })
})


export const refresh = asyncHandler(async(req , res) => {
  const token = req.cookies?.refreshToken;
  
  if(!token) return res.status(401).json({success:false , message:"Refresh session not found. Please login."});

  const decoded = jwt.verify(token , process.env.JWT_REFRESH_TOKEN)

  if(decoded.type !== "refresh" || ! decoded.jti){
    
  }

})

