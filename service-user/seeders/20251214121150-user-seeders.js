'use strict';
const bcrypt = require('bcrypt');
const { DATE } = require('sequelize');

/** @type {import('sequelize-cli').Migration} */
module.exports = {
  async up (queryInterface, Sequelize) {
      await queryInterface.bulkInsert('users', [
        {
          name: "ahmad",
          profession: "atmint",
          role: "admin",
          email: "ahmadrifaatdm@gmail.com",
          password: await bcrypt.hash('rahasia1234', 10),
          created_at: new Date(),
          updated_at: new Date()
        },
        {
          name: "faat",
          profession: "member",
          role: "student",
          email: "ahmadrifaatft09@gmail.com",
          password: await bcrypt.hash('rahasiaku1234', 10),
          created_at: new Date(),
          updated_at: new Date()
        },

    ]);
  },

  async down (queryInterface, Sequelize) {
      await queryInterface.bulkDelete('users', null, {});
  }
};
