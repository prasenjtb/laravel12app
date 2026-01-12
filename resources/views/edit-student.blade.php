<div>
    <!-- Because you are alive, everything is possible. - Thich Nhat Hanh -->
     <h1>Edit Student ( {{$count}})</h1>
     <h5>Created : @datetime($student->created_at)</h5>
     <form method="POST" action="/updatestudent">
        @csrf
        <input type="hidden" name="_method" value="PUT">
         <div>
             <label for="name">Name:</label>
             <input type="text" name="name" placeholder="Enter Name" wire:model="name" value="{{ $student->name }}">
             @error('name') <span class="error">{{ $message }}</span> @enderror
         </div>
         <div>
             <label for="email">Email:</label>
             <input type="email" name="email" placeholder="Enter Email" wire:model="email" value="{{ $student->email }}">
             @error('email') <span class="error">{{ $message }}</span> @enderror
         </div>
         <div>
             <label for="phone">Phone:</label>
             <input type="text" name="phone" placeholder="Enter Phone" wire:model="phone" value="{{ $student->phone }}">
             @error('phone') <span class="error">{{ $message }}</span> @enderror
         </div>
         <input type="hidden" name="id" value="{{ $student->id }}">
         <button type="submit">Update Student</button>
         <button type="button" onclick="window.location='{{ route('students.index') }}'">Cancel</button>
     </form>
</div>
