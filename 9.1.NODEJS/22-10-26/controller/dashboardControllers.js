import { Promise } from 'mongoose';
import bookSchema from '../model/bookmodel.js'
import employeeSchema from '../model/employeemodel.js'
import bcrypt from 'bcrypt'

const employee_book_regex = (value) => value.replace(/^([a-zA-Z\s\-]+?)[,\s]+([a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,})[,\s]+([a-zA-Z\s\-]+)$/)

const hobbies_From_Form  = (value) => value.split(",").map((hobby) => hobby.trim()).filter(Boolean);

const redirectWithMessage = (res , key , message) => res.redirect(`/dashboard?${key}=${encodeURIComponent(message)}`)

const handle_Form_Error = (res , error) => redirectWithMessage(res , "error" , error.message || "Unable to save the record.")

export const renderDashboard = async(req , res) => {
    try{
        const employeeSearch = String(req.query.employeeSearch || "").trim()
        const bookSearch = String(req.query.bookSearch || "").trim()

        const employeeFilter = employeeSearch ? {
            $or:["name" , "email" , "city"].map((field) => ({[field]:{$regex:employee_book_regex(employeeSearch) , $options:"i"}}))
        } : {};

         const bookFilter = bookSearch ? {
            $or:["title" , "author" , "category"].map((field) => ({[field]:{$regex:employee_book_regex(bookSearch) , $options:"i"}}))
        } : {};

        const [employees , books , employeeCount , bookCount , editingEmployee , editingBook] = await Promise.all([
            employeeSchema.find(employeeFilter).select("-password").sort({createdAt:-1}),
            bookSchema.find(bookFilter).sort({createdAt:-1}),
            employeeSchema.countDocuments(),
            bookSchema.countDocuments(),
            req.query.editEmployee ? employeeSchema.findById(req.query.editEmployee).select("-password") : null,
            req.query.editBook ? bookSchema.findById(req.query.editBook): null,
        ])

        res.render('dashboard' , {
            employees,
            books,
            employeeCount , 
            bookCount,
            employeeSearch , 
            bookSearch , 
            editingEmployee,
            editingBook,
            message:req.query.message || "",
            error:req.query.error || ""
        })
    }catch(err){
        console.error("Dashboard load error:" , err)
        res.status(500).send("Unable to load dashboard.")
    }
}