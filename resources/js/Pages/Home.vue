<template>
  <div class="p-4 max-w-2xl mx-auto">
    <h2 class="text-2xl mb-4 font-bold">Create New Post</h2>

    <form @submit.prevent="createPost" class="grid gap-4 bg-white p-4 shadow rounded border">
      <textarea
        v-model="form.body"
        placeholder="Write your post..."
        class="border p-2 rounded w-full"
        rows="3"
      ></textarea>
      <div v-if="form.errors.body" class="text-red-500 text-sm">{{ form.errors.body }}</div>
      <button 
        type="submit" 
        :disabled="form.processing"
        class="bg-green-500 text-white px-4 py-2 rounded disabled:opacity-50 hover:bg-green-600 transition"
      >
        Create Post
      </button>
    </form>

    <h2 class="text-2xl mt-8 mb-4 font-bold">All Posts</h2>

    <div v-for="post in posts" :key="post.id" class="border p-4 my-4 rounded shadow-sm bg-white">
      
      <div v-if="editingPostId !== post.id">
        <p class="text-lg">{{ post.body }}</p>
        <p class="text-[10px] text-gray-400 mt-1">
    {{ new Date(post.created_at).toLocaleString() }}
  </p>
         
        <div class="mt-3 flex gap-2">
           <button @click="startEditing(post)" class="text-sm bg-gray-100 px-3 py-1 rounded hover:bg-gray-200">Edit</button>
          <button @click="deletePost(post.id)" class="text-sm bg-red-50 px-3 py-1 rounded text-red-600 hover:bg-red-100">Delete</button>
        </div>
      </div>

      <div v-else>
        <textarea v-model="editBody" class="border p-2 rounded w-full" rows="3"></textarea>
        <div class="mt-2 flex gap-2">
          <button @click="saveBody(post.id)" class="bg-blue-500 text-white px-4 py-1 rounded">Save</button>
          <button @click="cancelEditing" class="bg-gray-400 text-white px-4 py-1 rounded">Cancel</button>
        </div>
      </div>

      <hr class="my-4">

      <div class="ml-4">
        <h3 class="font-semibold text-gray-700 mb-2">Comments</h3>
        
        <div v-if="post.comments && post.comments.length > 0" class="space-y-2 mb-4">
         
    
          <div v-for="comment in post.comments" :key="comment.id" class="bg-gray-50 p-2 rounded text-sm border mb-2">
    <div class="font-bold text-blue-600 mb-1">
        {{ comment.username }}
    </div>
    
    <div class="text-gray-700">
        {{ comment.body }}
    </div>
</div>
        </div>
        <p v-else class="text-gray-400 text-sm mb-4">No comments yet.</p>

        <form @submit.prevent="submitComment(post.id)" class="flex gap-2">
          
          <input 
            v-model="commentForm.username" 
            placeholder="Username"
            class="border p-2 rounded  text-sm  focus:ring-blue-300 outline-none"
            :disabled="commentForm.processing"
          />
          <input 
            v-model="commentForm.body" 
            placeholder="Add a comment..." 
            class="border p-2 rounded  text-sm  focus:ring-blue-300 outline-none"
            :disabled="commentForm.processing"
          />
          <button 
            type="submit" 
            :disabled="commentForm.processing || !commentForm.body"
            class="bg-blue-500 text-white px-4 py-1 rounded text-sm disabled:opacity-50"
          >
            Send
          </button>
        </form>
       
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useForm, router } from '@inertiajs/vue3' 

defineProps({
  posts: Array 
})

const form = useForm({
  body: '',
})


const commentForm = useForm({
  username: '',
  body: '',
})

const editingPostId = ref(null)
const editBody = ref('') 

function createPost() {
  form.post('/post', {
    onSuccess: () => form.reset('body')
  })
}

function deletePost(id) {
  if (confirm) {
    router.delete(`/post/${id}`, { preserveScroll: true })
  }
}

function startEditing(post) {
  editingPostId.value = post.id
  editBody.value = post.body 
}

function saveBody(id) {
  router.post('/post', { body: editBody.value, id: id }, {
    onSuccess: () => {
      editingPostId.value = null
      editBody.value = ''
    }
  })
}

function cancelEditing() {
  editingPostId.value = null
  editBody.value = ''
}


function submitComment(postId) {
  commentForm.post(`/post/${postId}/comment`, {
    preserveScroll: true,
    onSuccess: () => commentForm.reset('body')
  })
}
</script>