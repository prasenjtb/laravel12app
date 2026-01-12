<div>
    <!-- Because you are alive, everything is possible. - Thich Nhat Hanh -->
     <h1>Add New Student</h1>
     <form method="POST" action="/addstudent">
        @csrf
         <div>
             <label for="name">Name:</label>
             <input type="text" name="name" placeholder="Enter Name" wire:model="name">
             @error('name') <span class="error">{{ $message }}</span> @enderror
         </div>
         <div>
             <label for="email">Email:</label>
             <input type="email" name="email" placeholder="Enter Email" wire:model="email">
             @error('email') <span class="error">{{ $message }}</span> @enderror
         </div>
         <div>
             <label for="phone">Phone:</label>
             <input type="text" name="phone" placeholder="Enter Phone" wire:model="phone">
             @error('phone') <span class="error">{{ $message }}</span> @enderror
         </div>
         <button type="submit">Save Student</button>
         <button type="button" onclick="window.location='{{ route('students.index') }}'">Cancel</button>
     </form>
</div>
