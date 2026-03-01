const jwt = require('jsonwebtoken');

const JWT_SECRET = 'nigga0n3';

// create basic token dengan proses sinkronus
// const token = jwt.sign({ 
//     data: { kelas: 'bwamicro' } }, 
//     JWT_SECRET,
//     { expiresIn: '20m' });
//  console.log(token);

// // asinkronus - create token
// jwt.sign({ data: { kelas: 'bwamicro' } }, JWT_SECRET, { expiresIn: '20m' }, (err, token) => {
//     console.log(token);
// });

const token1 = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJkYXRhIjp7ImtlbGFzIjoiYndhbWljcm8ifSwiaWF0IjoxNzY3NTY1MDQyLCJleHAiOjE3Njc1NjYyNDJ9.X_gxIg5n706WArn42DaocbJLvVltrgb0XGzOBnsOqDQ'

// cara 1 verifikasi token
// jwt.verify(token1, '423524346', (err, decoded) => {
//     if (err) {
//         console.log(err.message);
//         return;
//     }
//     console.log(decoded);
// });

// cara 2
try {
    const decoded = jwt.verify(token1, JWT_SECRET);
    console.log(decoded)
} catch (error) {
    console.log(err.message);
}

// console.log("token")