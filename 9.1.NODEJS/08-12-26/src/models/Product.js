import mongoose from "mongoose";

const productSchema = new mongoose.Schema({
    title:{type:String , required:true},
    description:{type:String , required:true},
    price:{type:Number , required:true , min:0},
    colors:{type:[String] , required:true},
    image:{type:[String] , required:true},
    stock:{type:Number , default:0 , min:0},
    category:{type:String , required:true , enum:["Electronics" , "Fashion" , "Books" , "Food" , "Sports"]}
} , {timestamps:true})

export const Product = mongoose.model("Product" , productSchema)

