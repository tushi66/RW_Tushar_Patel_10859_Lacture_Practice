import jwt from "jsonwebtoken";

const generateToken = (userid) => jwt.sign({id:userid} , process.env.JWT_SECRET , {
    expiresIn:process.env.JWT_EXPIRE_IN || '1d'
})

export default generateToken