import { defineStore } from 'pinia'

export const useTodosStore = defineStore('todos', {

  state: () => ({
    todos: [
      {
        id: 1,
        text: 'Learn Vue Router',
        completed: false
      },

      {
        id: 2,
        text: 'Practice Pinia',
        completed: true
      }
    ],

    nextId: 3
  }),

  actions: {

    addTodo(todoText) {

      this.todos.push({
        id: this.nextId,
        text: todoText,
        completed: false
      })

      this.nextId++
    },

    removeTodo(todoId) {

      this.todos = this.todos.filter(function(todo) {
        return todo.id !== todoId
      })
    },

    toggleTodo(todoId) {

      const foundTodo = this.todos.find(function(todo) {
        return todo.id === todoId
      })

      if (foundTodo) {
        foundTodo.completed = !foundTodo.completed
      }
    }

  }

})
