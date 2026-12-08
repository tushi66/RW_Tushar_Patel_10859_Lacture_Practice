import express from 'express'

import { createEmployeeForm , updateEmployeeForm , deleteEmployeeForm , createBookFromForm , updateBookFromForm , deleteBookFromForm , renderDashboard } from '../controller/dashboardControllers.js'

const dashboardRoute = express.Router()

dashboardRoute
    .get("/dashboard" , renderDashboard)
    .post("/employees" , createEmployeeForm)
    .post("/employees/:id/update" , updateEmployeeForm)
    .post("/employees/:id/delete" , deleteEmployeeForm)
    .post("/books" , createBookFromForm)
    .post("/books/:id/update" , updateBookFromForm)
    .post("/books/:id/delete" , deleteBookFromForm)


export default dashboardRoute