import { Product } from "../models/Product.js"; 

// User

// see all products

const getAllProduct = async(req , res) => {
    try{
        const {search , category} = req.query;

        let filter = {};

        if(search){
            filter.$or=[
                {
                    name:{$regex:search , $options:"i"}
                },
                {
                    description:{
                        $regex:search,
                        $options:"i"
                    }
                }
            ]
        }

        if(category && category !== "All"){
            filter.category = category
        }

        const products = await Product.find(filter).sort({createdAt:-1})

        res.status(200).json({
            success:true,
            data:products,
            count:products.length
        })
    }catch(error){
        res.status(500).json({
            success:false,
            message:error.message
        })
    }
}



// see single product




// Admin

// add product

const addProduct = async(req , res) => {
    try{
        const {title , description , price , category , image , colors} = req.body;

        // validation

        if(!title || !description || !price || !category || !image || !colors){
            return res.status(400).json({
                message:"All Field are required."
            })
        }

        const product = await Product.create({
            title,
            description,
            price,
            category,
            image,
            colors,
            createdBy:req.user._id
        })

        res.status(201).json({
            success:true,
            message:"Product Added Successfully.",
            data:product
        })

    }catch(error){
        res.status(500).json({
            success:false,
            message:error.message
        })
    }
}

// update product

// delete product 

