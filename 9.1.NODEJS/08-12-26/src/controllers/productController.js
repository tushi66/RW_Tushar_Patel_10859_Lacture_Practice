import { Product } from "../models/Product.js"; 

// User

// see all products

export const getAllProduct = async(req , res) => {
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
// Public - anyone can see product details

export const getProductById = async (req, res) => {
    try {

        // req.params.id = the :id from URL
        const product = await Product.findById(req.params.id);

        if (!product) {
            return res.status(404).json({
                success: false,
                message: "Product not found."
            });
        }

        res.status(200).json({
            success: true,
            product
        });

    } catch (error) {
        res.status(500).json({
            success: false,
            message: error.message
        });
    }
};


// Admin
// add product

export const addProduct = async(req , res) => {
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

// UPDATE PRODUCT (Admin Only) //
// Only admin can update products

export const updateProduct = async (req, res) => {
    try {

        // Find product and update with new data
        // { new: true } = return updated product, not old one
        const product = await Product.findByIdAndUpdate(
            req.params.id,
            req.body,
            { new: true, runValidators: true }
        );

        if (!product) {
            return res.status(404).json({
                success: false,
                message: "Product not found."
            });
        }

        res.status(200).json({
            success: true,
            message: "Product updated successfully!",
            product
        });

    } catch (error) {
        res.status(500).json({
            success: false,
            message: error.message
        });
    }
};

// DELETE PRODUCT (Admin Only) //
// Only admin can delete products

export const deleteProduct = async (req, res) => {
    try {

        const product = await Product.findByIdAndDelete(req.params.id);

        if (!product) {
            return res.status(404).json({
                success: false,
                message: "Product not found."
            });
        }

        res.status(200).json({
            success: true,
            message: "Product deleted successfully!"
        });

    } catch (error) {
        res.status(500).json({
            success: false,
            message: error.message
        });
    }
};

