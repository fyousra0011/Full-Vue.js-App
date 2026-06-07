<style scoped>

.todo-item {
  display: flex;
  justify-content: space-between;
  align-items: center;

  background: #f9fafb;

  border: 1px solid #e5e7eb;

  border-radius: 8px;

  padding: 1rem;

  margin-bottom: 1rem;
}

.todo-content {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.todo-text.completed {
  text-decoration: line-through;
  color: #6b7280;
}

.todo-buttons {
  display: flex;
  gap: 0.5rem;
}

.todo-buttons button {
  background: #2563eb;
  color: white;

  border: none;

  padding: 0.5rem 0.8rem;

  border-radius: 6px;
}

</style>