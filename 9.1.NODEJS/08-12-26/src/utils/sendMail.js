import nodemailer from "nodemailer";

const sendMail = async({to , subject , text}) => {
    if(!process.env.SMTP_HOST){
        console("\n----📧 Email Printed Demo in Terminal-----")
        console.log('To      :' , to)
        console.log('Subject      :' , subject)
        console.log(text)
        console.log("==============================================");
        return
    }

    // const transporter = nodemailer.createTransport({
    //     host: ,
    //     port: ,
    //     auth:
    // })


}