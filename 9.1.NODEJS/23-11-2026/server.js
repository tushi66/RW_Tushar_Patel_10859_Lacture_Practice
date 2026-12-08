import express from 'express'
import mongoose from 'mongoose'
import dotenv from 'dotenv'
import helmet from 'helmet'
import cors from 'cors'
import connectDB from './src/config/db.js'

dotenv.config({
    path:'./.env'
})

const app = express()
const PORT = process.env.PORT

connectDB();

app.listen(PORT , (error) => {
    error ? console.log("Server not connected.") : console.log("Server successfully started.");
})