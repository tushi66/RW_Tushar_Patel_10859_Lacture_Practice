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



// createEmployee via Form

export const createEmployeeForm = async(req , res) => {
    try{

        const {name , email , password , gender , city} = req.body

        if(!password || password.length < 6){
            return redirectWithMessage(res , "error" , "Password Must be at least 6 characters.")
        }

        await employeeSchema.create({
            name,
            email,
            password:await bcrypt.hash(password , 10),
            gender,
            city,
            hobby:hobbies_From_Form(req.body.hobby || "")
        })

        redirectWithMessage(res , "message" , "Employee Created Successfully.")

    }catch(err){
        handle_Form_Error(res , err)
    }
}

// update employee

export const updateEmployeeForm = async(req , res) => {
    try{

        const {name , email , gender , city} = req.body

        const updates = {
            name,
            email,
            gender,
            city,
            hobby:hobbies_From_Form(req.body.hobby || "")
        }

        if(req.body.password){
            if(req.body.password.length < 6){
                 return redirectWithMessage(res , "error" , "Password Must be at least 6 characters.")
            }
            updates.password = await bcrypt.hash(req.body.password , 10)
        }

        const employee = await employeeSchema.findByIdAndUpdate(req.params.id , updates , {
            new:true,
            runValidators:true
        })

        if(!employee) return redirectWithMessage(res , "error" , "Employee not found.")

        redirectWithMessage(res , "message" , "Employee updated successfully.")

    }catch(err){
        handle_Form_Error(res , err)
    }
}

// delete employee

export const deleteEmployeeForm = async(req , res) => {
    try{

        const employee = await employeeSchema.findByIdAndDelete(req.params.id)

        if(!employee) return redirectWithMessage(res , "error" , "Employee not found.")

        redirectWithMessage(res , "message" , "Employee deleted successfully.")

    }catch(err){
        handle_Form_Error(res , err)
    }
}



const bookFieldsFromForm = (body) => ({
  title: body.title,
  author: body.author,
  category: body.category,
  price: body.price === "" ? NaN : Number(body.price),
  quantity: body.quantity === "" ? NaN : Number(body.quantity)
});

export const createBookFromForm = async (req, res) => {
  try {
    await bookSchema.create(bookFieldsFromForm(req.body));
    redirectWithMessage(res, "message", "Book created successfully.");
  } catch (error) {
    handleFormError(res, error);
  }
};

export const updateBookFromForm = async (req, res) => {
  try {
    const book = await bookSchema.findByIdAndUpdate(req.params.id, bookFieldsFromForm(req.body), {
      new: true,
      runValidators: true
    });
    if (!book) return redirectWithMessage(res, "error", "Book not found.");
    redirectWithMessage(res, "message", "Book updated successfully.");
  } catch (error) {
    handle_Form_Error(res, error);
  }
};

export const deleteBookFromForm = async (req, res) => {
  try {
    const book = await bookSchema.findByIdAndDelete(req.params.id);
    if (!book) return redirectWithMessage(res, "error", "Book not found.");
    redirectWithMessage(res, "message", "Book deleted successfully.");
  } catch (error) {
    handleFormError(res, error);
  }
};
