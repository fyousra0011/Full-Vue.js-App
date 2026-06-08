import { defineStore } from 'pinia'

function saveTodos(todos) {
  localStorage.setItem(
    'todos',
    JSON.stringify(todos)
  )
}

function loadTodos() {

  const savedTodos =
    localStorage.getItem('todos')

  if (savedTodos) {
    return JSON.parse(savedTodos)
  }

  return [
    {
      id: 1,
      text: 'Learn Vue Router',
      completed: false
    },
    {
      id: 2,
      text: 'Learn Pinia',
      completed: false
    }
  ]
}

export const useTodosStore = defineStore(
  'todos',
  {

    state: () => ({
      todos: loadTodos()
    }),

    actions: {

      addTodo(todoText) {

        const newTodo = {
          id: Date.now(),
          text: todoText,
          completed: false
        }

        this.todos.push(newTodo)

        saveTodos(this.todos)
      },

      removeTodo(todoId) {

        this.todos = this.todos.filter(
          function(todo) {
            return todo.id !== todoId
          }
        )

        saveTodos(this.todos)
      },

      toggleTodo(todoId) {

        const foundTodo =
          this.todos.find(function(todo) {
            return todo.id === todoId
          })

        if (foundTodo) {

          foundTodo.completed =
            !foundTodo.completed

          saveTodos(this.todos)
        }
      }

    }

  }
)